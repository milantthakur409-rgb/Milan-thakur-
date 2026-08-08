extends Control
class_name VirtualJoystick
## Reusable on-screen virtual joystick for touch devices.
##
## Emits a normalized 2D vector describing the current stick direction and
## magnitude. Designed for the left-thumb movement control, but is generic
## enough to be reused for the right-thumb aim control in a later stage.
##
## Behaviour:
##   - DYNAMIC mode: the base appears wherever the player first touches inside
##     this control's rect, which is comfortable for varied hand sizes / grips.
##   - FIXED mode: the base stays where it is placed in the editor.
## Multi-touch safe: each joystick tracks a single finger by its touch index,
## so the movement and aim joysticks never steal each other's fingers.

signal drag_started
signal drag_changed(vector: Vector2)   ## normalized (-1..1 each axis), length <= 1
signal drag_ended

enum Mode { FIXED, DYNAMIC }

@export var mode: Mode = Mode.DYNAMIC
## Max distance (px) the knob can travel from the base centre.
@export var max_radius: float = 90.0
## Fraction of max_radius that must be exceeded before output is non-zero.
@export_range(0.0, 1.0, 0.01) var dead_zone: float = 0.12
## In dynamic mode, hide the visuals until the player touches.
@export var hide_until_touch: bool = true

@onready var _base: TextureRect = $Base
@onready var _knob: TextureRect = $Base/Knob

var _touch_index: int = -1          # -1 means "not currently held"
var _output: Vector2 = Vector2.ZERO
var _base_home: Vector2             # editor-configured base position (fixed mode)

## Public read-only access to the current normalized output.
var output: Vector2:
	get: return _output


func _ready() -> void:
	_base_home = _base.position
	if mode == Mode.DYNAMIC and hide_until_touch:
		_base.visible = false
	_center_knob()


func _gui_input(event: InputEvent) -> void:
	if event is InputEventScreenTouch:
		if event.pressed and _touch_index == -1:
			_begin_touch(event.index, event.position)
			accept_event()
		elif not event.pressed and event.index == _touch_index:
			_end_touch()
			accept_event()
	elif event is InputEventScreenDrag and event.index == _touch_index:
		_update_touch(event.position)
		accept_event()


func _begin_touch(index: int, local_pos: Vector2) -> void:
	_touch_index = index
	if mode == Mode.DYNAMIC:
		_base.position = local_pos - _base.size * 0.5
		_base.visible = true
	_update_touch(local_pos)
	drag_started.emit()


func _update_touch(local_pos: Vector2) -> void:
	var center: Vector2 = _base.position + _base.size * 0.5
	var offset: Vector2 = local_pos - center
	var clamped: Vector2 = offset.limit_length(max_radius)
	_knob.position = _base.size * 0.5 + clamped - _knob.size * 0.5

	var raw: Vector2 = clamped / max_radius
	if raw.length() < dead_zone:
		_output = Vector2.ZERO
	else:
		# Rescale so movement ramps smoothly from the dead-zone edge to full.
		var scaled: float = (raw.length() - dead_zone) / (1.0 - dead_zone)
		_output = raw.normalized() * clamp(scaled, 0.0, 1.0)
	drag_changed.emit(_output)


func _end_touch() -> void:
	_touch_index = -1
	_output = Vector2.ZERO
	_center_knob()
	if mode == Mode.DYNAMIC:
		_base.position = _base_home
		if hide_until_touch:
			_base.visible = false
	drag_changed.emit(_output)
	drag_ended.emit()


func _center_knob() -> void:
	_knob.position = _base.size * 0.5 - _knob.size * 0.5


func is_active() -> bool:
	return _touch_index != -1
