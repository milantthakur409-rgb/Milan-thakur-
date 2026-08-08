extends Control
class_name StatBar
## Reusable labelled progress bar for HUD stats (health, armor, and later
## XP/ammo). Resizes a coloured fill via its right anchor and shows a
## "LABEL current/max" readout.

@export var label_text: String = "HP"
@export var fill_color: Color = Color(0.82, 0.24, 0.24)

@onready var _fill: ColorRect = $Fill
@onready var _label: Label = $Label

var _max: float = 1.0


func _ready() -> void:
	_fill.color = fill_color


## Update the bar. `current` is clamped into [0, maximum].
func set_values(current: float, maximum: float) -> void:
	_max = maxf(maximum, 0.001)
	var t: float = clampf(current / _max, 0.0, 1.0)
	_fill.anchor_right = t
	_fill.offset_right = 0.0
	_label.text = "%s  %d/%d" % [label_text, roundi(current), roundi(maximum)]
