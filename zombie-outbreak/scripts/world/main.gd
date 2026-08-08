extends Node2D
## Root controller for the play scene.
##
## Stage 1: wires the movement joystick to the player and the camera to the
## ground renderer.
## Stage 2: connects the player's survival stats to the HUD bars and handles
## death (pause + retry overlay). Kept deliberately thin; Stage 4 grows this
## into the wave/score/game-state manager.

@onready var _player: Player = $Player
@onready var _camera: Camera2D = $Player/Camera2D
@onready var _ground: Ground = $Ground
@onready var _hud: CanvasLayer = $HUD

@onready var _health_bar: StatBar = _hud.get_node("TopBars/HealthBar")
@onready var _armor_bar: StatBar = _hud.get_node("TopBars/ArmorBar")
@onready var _death_overlay: Control = _hud.get_node("DeathOverlay")
@onready var _retry_button: Button = _hud.get_node("DeathOverlay/RetryButton")


func _ready() -> void:
	_ground.set_camera(_camera)

	# Route the movement joystick output into the player each time it changes.
	var move_joystick := _hud.get_node("MoveJoystick") as VirtualJoystick
	move_joystick.drag_changed.connect(_on_move_joystick_changed)

	# Survival stats -> HUD, and death handling.
	_player.health_changed.connect(_on_player_health_changed)
	_player.died.connect(_on_player_died)
	_retry_button.pressed.connect(_on_retry_pressed)

	# Pull initial values now that the HUD is connected.
	_player.refresh_stats()


func _on_move_joystick_changed(vector: Vector2) -> void:
	_player.set_move_input(vector)


func _on_player_health_changed(health: float, max_health: float, armor: float, max_armor: float) -> void:
	_health_bar.set_values(health, max_health)
	_armor_bar.set_values(armor, max_armor)


func _on_player_died() -> void:
	_death_overlay.visible = true
	get_tree().paused = true


func _on_retry_pressed() -> void:
	get_tree().paused = false
	get_tree().reload_current_scene()
