extends Node
class_name ObjectPool
## Generic object pool for frequently spawned/despawned nodes.
##
## Used for zombies now, and reused for projectiles in Stage 3. Pooling avoids
## the per-frame cost of instantiating/freeing scenes during heavy waves, which
## matters a lot on low/mid-range Android hardware.
##
## Contract: the pooled scene's root MUST implement `activate()` and
## `deactivate()`. `activate()` should fully reset the node to a fresh usable
## state; `deactivate()` should make it inert (invisible, no processing, no
## collision) so it can rest in the pool.

## Scene instantiated to grow the pool.
@export var scene: PackedScene
## Number of instances to create up front (spreads out instantiation cost).
@export var prewarm: int = 0

signal object_created(obj: Node)

var _available: Array[Node] = []


func _ready() -> void:
	for _i in prewarm:
		var n := _instantiate()
		n.deactivate()
		_available.append(n)


## Get a ready-to-use instance (reused if one is free, else a new one).
func acquire() -> Node:
	var n: Node
	if _available.is_empty():
		n = _instantiate()
	else:
		n = _available.pop_back()
	n.activate()
	return n


## Return an instance to the pool for later reuse.
func release(n: Node) -> void:
	if n in _available:
		return  # guard against double-release
	n.deactivate()
	_available.append(n)


func _instantiate() -> Node:
	var n := scene.instantiate()
	add_child(n)
	object_created.emit(n)
	return n
