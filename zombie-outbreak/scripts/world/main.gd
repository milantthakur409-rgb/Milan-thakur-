extends Node2D
## Root controller for the play scene (Stage 1).
##
## Wires the HUD's movement joystick to the player, and hands the active
## camera to the procedural ground so the floor renders around the view.
## Later stages will grow this into the wave/spawn/game-state manager, so the
## responsibilities are kept deliberately thin and explicit for now.

@onready var _player: Player = $Player
@onready var _camera: Camera2D = $Player/Camera2D
@onready var _ground: Ground = $Ground
@onready var _hud: CanvasLayer = $HUD


func _ready() -> void:
	_ground.set_camera(_camera)

	# Route the movement joystick output into the player each time it changes.
	var move_joystick := _hud.get_node("MoveJoystick") as VirtualJoystick
	move_joystick.drag_changed.connect(_on_move_joystick_changed)


func _on_move_joystick_changed(vector: Vector2) -> void:
	_player.set_move_input(vector)
