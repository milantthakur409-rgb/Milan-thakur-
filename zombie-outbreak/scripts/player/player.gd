extends CharacterBody2D
class_name Player
## Top-down player controller.
##
## Stage 1: movement (virtual joystick on touch, WASD/arrows on desktop) with
## the sprite rotating toward travel.
## Stage 2: adds a health + armor survival model, brief post-hit invulnerability,
## and death signalling. Ammo/score and shooting arrive in later stages, but the
## exported stats keep a stable interface for the rest of the codebase.

signal health_changed(health: float, max_health: float, armor: float, max_armor: float)
signal died

# --- Movement ---
## Movement speed in pixels/second at full stick deflection.
@export var move_speed: float = 320.0
## How quickly the body reaches target velocity (higher = snappier).
@export var acceleration: float = 14.0
## How quickly the sprite turns to face the movement direction (radians/sec).
@export var turn_speed: float = 12.0

# --- Survival stats ---
@export var max_health: float = 100.0
@export var max_armor: float = 50.0
## Seconds of invulnerability after taking a hit (stops instant multi-kills).
@export var hit_invulnerability: float = 0.4

@onready var _sprite: Sprite2D = $Sprite

# Normalized movement request, set each frame from the joystick + keyboard.
var _move_input: Vector2 = Vector2.ZERO
var _facing: float = 0.0   # current facing angle in radians

var _health: float = 0.0
var _armor: float = 0.0
var _invuln: float = 0.0
var _dead: bool = false


func _ready() -> void:
	add_to_group("player")
	_facing = rotation
	_health = max_health
	_armor = max_armor


## Called by the HUD's movement joystick. Vector is normalized (length <= 1).
func set_move_input(vector: Vector2) -> void:
	_move_input = vector


## Re-broadcast current stats. Called by Main after it connects, so the HUD
## initialises correctly (the _ready-time emit would otherwise be missed).
func refresh_stats() -> void:
	health_changed.emit(_health, max_health, _armor, max_armor)


## Apply incoming damage. While armor remains it soaks half of each hit.
func take_damage(amount: float) -> void:
	if _dead or _invuln > 0.0 or amount <= 0.0:
		return

	var remaining := amount
	if _armor > 0.0:
		var absorbed: float = minf(_armor, amount * 0.5)
		_armor -= absorbed
		remaining -= absorbed
	_health -= remaining
	_invuln = hit_invulnerability

	if _health <= 0.0:
		_health = 0.0
		_dead = true
		health_changed.emit(_health, max_health, _armor, max_armor)
		died.emit()
		return

	health_changed.emit(_health, max_health, _armor, max_armor)


func is_dead() -> bool:
	return _dead


func _physics_process(delta: float) -> void:
	if _invuln > 0.0:
		_invuln = maxf(0.0, _invuln - delta)
		# Blink while invulnerable for readable hit feedback.
		_sprite.modulate.a = 0.4 if int(_invuln * 20.0) % 2 == 0 else 1.0
	else:
		_sprite.modulate.a = 1.0

	if _dead:
		velocity = Vector2.ZERO
		move_and_slide()
		return

	# Keyboard fallback lets us test on desktop without a touch screen.
	var keyboard := Input.get_vector("move_left", "move_right", "move_up", "move_down")
	var input := _move_input if _move_input.length() > keyboard.length() else keyboard

	var target_velocity := input * move_speed
	velocity = velocity.lerp(target_velocity, clampf(acceleration * delta, 0.0, 1.0))
	move_and_slide()

	# Rotate the sprite toward travel direction only while actually moving.
	if velocity.length() > 5.0:
		_facing = lerp_angle(_facing, velocity.angle(), clampf(turn_speed * delta, 0.0, 1.0))
		_sprite.rotation = _facing
