extends CharacterBody2D
class_name Zombie
## A basic chasing zombie.
##
## Stage 2 behaviour: acquire the player as a target, walk toward them, and
## bite on contact using an attack cooldown. Health/damage stats are exported
## so later stages can define fast/tank/special variants from the same script,
## and `take_damage()` is implemented now so Stage 3 shooting plugs straight in.
##
## Designed to be pooled: `activate()` / `deactivate()` fully (re)initialise the
## node so the ObjectPool can recycle it across waves.

signal died(zombie: Zombie)

## Movement speed in px/sec.
@export var speed: float = 90.0
@export var max_health: float = 30.0
## Damage dealt to the player per bite.
@export var damage: float = 8.0
## Seconds between bites while in contact.
@export var attack_interval: float = 0.8
## Distance (px) at which the zombie stops and bites.
@export var attack_range: float = 42.0
## Rewards granted to the player on death (consumed in Stage 4).
@export var xp_reward: int = 5
@export var coin_reward: int = 2

@onready var _sprite: Sprite2D = $Sprite
@onready var _collision: CollisionShape2D = $Collision

var _health: float = 0.0
var _target: Node2D = null
var _attack_cooldown: float = 0.0
var _alive: bool = false


func _ready() -> void:
	add_to_group("zombies")


# --- Pooling interface -------------------------------------------------------

func activate() -> void:
	_alive = true
	_health = max_health
	_attack_cooldown = 0.0
	velocity = Vector2.ZERO
	visible = true
	_sprite.modulate = Color.WHITE
	_collision.disabled = false
	process_mode = Node.PROCESS_MODE_INHERIT
	_acquire_target()


func deactivate() -> void:
	_alive = false
	velocity = Vector2.ZERO
	visible = false
	# Deferred so we don't touch physics state mid-collision resolution.
	_collision.set_deferred("disabled", true)
	process_mode = Node.PROCESS_MODE_DISABLED


# --- Combat ------------------------------------------------------------------

func take_damage(amount: float) -> void:
	if not _alive:
		return
	_health -= amount
	if _health <= 0.0:
		_die()
	else:
		# Quick hit flash; refined in the Stage 8 polish pass.
		_sprite.modulate = Color(1.0, 0.55, 0.55)


func _die() -> void:
	_alive = false
	# Emit for the spawner to reclaim us and (Stage 4) award coins/XP.
	died.emit(self)


# --- AI ----------------------------------------------------------------------

func _physics_process(delta: float) -> void:
	if not _alive:
		return
	if not is_instance_valid(_target):
		_acquire_target()
		return

	var to_player: Vector2 = _target.global_position - global_position
	var dist: float = to_player.length()

	if dist > attack_range:
		velocity = (to_player / max(dist, 0.001)) * speed
	else:
		velocity = Vector2.ZERO
		_try_attack()

	move_and_slide()

	# Always face the player so the reaching arms point the right way.
	if dist > 0.001:
		_sprite.rotation = to_player.angle()

	_attack_cooldown = maxf(0.0, _attack_cooldown - delta)


func _try_attack() -> void:
	if _attack_cooldown > 0.0:
		return
	if is_instance_valid(_target) and _target.has_method("take_damage"):
		_target.take_damage(damage)
	_attack_cooldown = attack_interval


func _acquire_target() -> void:
	_target = get_tree().get_first_node_in_group("player") as Node2D
