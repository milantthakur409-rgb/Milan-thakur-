extends Node2D
class_name ZombieSpawner
## Spawns zombies in a ring around the player at a steady interval.
##
## Stage 2 keeps this simple: continuous spawning up to a live cap, positioned
## just outside the camera view so zombies "appear" from off-screen and close
## in. Stage 4 replaces the fixed interval with wave pacing/budgets, but the
## pooling + spawn-ring logic here stays.

## Pool that supplies zombie instances.
@export var pool_path: NodePath
## Seconds between spawns.
@export var spawn_interval: float = 1.6
## Hard cap on simultaneously active zombies (protects low-end framerate).
@export var max_alive: int = 30
## Ring radius around the player where zombies appear (should be off-screen).
@export var spawn_radius_min: float = 720.0
@export var spawn_radius_max: float = 920.0
## Keep spawns inside the arena walls (matches Main's ±1000 arena, minus body).
@export var arena_half_extent: float = 960.0

@onready var _pool: ObjectPool = get_node(pool_path)

var _target: Node2D = null
var _timer: float = 0.0
var _alive_count: int = 0


func _ready() -> void:
	_target = get_tree().get_first_node_in_group("player") as Node2D


func _process(delta: float) -> void:
	if not is_instance_valid(_target):
		_target = get_tree().get_first_node_in_group("player") as Node2D
		return

	_timer -= delta
	if _timer <= 0.0 and _alive_count < max_alive:
		_spawn_one()
		_timer = spawn_interval


func _spawn_one() -> void:
	var z := _pool.acquire() as Zombie
	# Connect once; the connection survives pool recycling.
	if not z.died.is_connected(_on_zombie_died):
		z.died.connect(_on_zombie_died)
	z.global_position = _random_spawn_position()
	_alive_count += 1


func _random_spawn_position() -> Vector2:
	var angle: float = randf() * TAU
	var r: float = randf_range(spawn_radius_min, spawn_radius_max)
	var pos: Vector2 = _target.global_position + Vector2(cos(angle), sin(angle)) * r
	pos.x = clampf(pos.x, -arena_half_extent, arena_half_extent)
	pos.y = clampf(pos.y, -arena_half_extent, arena_half_extent)
	return pos


func _on_zombie_died(z: Zombie) -> void:
	_pool.release(z)
	_alive_count = maxi(0, _alive_count - 1)
