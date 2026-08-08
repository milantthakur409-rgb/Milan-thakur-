extends CharacterBody2D
class_name Player
## Top-down player controller.
##
## Stage 1 responsibility: read movement input (virtual joystick on touch,
## WASD/arrows on desktop for quick testing) and move the body, keeping the
## sprite rotated toward the direction of travel. Health/armor/ammo/score and
## shooting are intentionally left for later stages, but the exported stats
## below are declared now so the rest of the codebase can already reference a
## stable interface.

## Movement speed in pixels/second at full stick deflection.
@export var move_speed: float = 320.0
## How quickly the body reaches target velocity (higher = snappier).
@export var acceleration: float = 14.0
## How quickly the sprite turns to face the movement direction (radians/sec).
@export var turn_speed: float = 12.0

@onready var _sprite: Sprite2D = $Sprite

# Normalized movement request, set each frame from joystick + keyboard.
var _move_input: Vector2 = Vector2.ZERO
var _facing: float = 0.0   # current facing angle in radians


func _ready() -> void:
	_facing = rotation


## Called by the HUD's movement joystick. Vector is normalized (length <= 1).
func set_move_input(vector: Vector2) -> void:
	_move_input = vector


func _physics_process(delta: float) -> void:
	# Keyboard fallback lets us test on desktop without a touch screen.
	var keyboard := Input.get_vector("move_left", "move_right", "move_up", "move_down")
	var input := _move_input if _move_input.length() > keyboard.length() else keyboard

	var target_velocity := input * move_speed
	velocity = velocity.lerp(target_velocity, clamp(acceleration * delta, 0.0, 1.0))
	move_and_slide()

	# Rotate the sprite toward travel direction only while actually moving.
	if velocity.length() > 5.0:
		_facing = lerp_angle(_facing, velocity.angle(), clamp(turn_speed * delta, 0.0, 1.0))
		_sprite.rotation = _facing
