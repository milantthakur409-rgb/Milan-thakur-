extends Node2D
class_name Ground
## Draws a lightweight tiled grid as the arena floor.
##
## Rather than shipping a bitmap tilesheet for Stage 1, the floor is rendered
## procedurally in _draw(): cheap, resolution-independent placeholder art with
## zero import assets. It only redraws around the camera, so cost stays flat
## regardless of arena size. Swap this for a real TileMap once art exists.

@export var cell_size: float = 96.0
@export var floor_color_a: Color = Color(0.13, 0.16, 0.14)
@export var floor_color_b: Color = Color(0.15, 0.19, 0.16)
@export var grid_line_color: Color = Color(1, 1, 1, 0.04)
## How far beyond the viewport (in cells) to keep drawing, avoids pop-in.
@export var padding_cells: int = 2

var _camera: Camera2D


func _ready() -> void:
	# Draw beneath everything else.
	z_index = -100


func set_camera(cam: Camera2D) -> void:
	_camera = cam


func _process(_delta: float) -> void:
	# Follow the camera so the visible window is always covered.
	queue_redraw()


func _draw() -> void:
	var view_size := get_viewport_rect().size
	var center := _camera.global_position if _camera else get_viewport_rect().size * 0.5
	# Convert to this node's local space (Ground sits at origin).
	center -= global_position

	var half := view_size * 0.5 / _get_zoom()
	var pad := cell_size * padding_cells

	var start_x := int(floor((center.x - half.x - pad) / cell_size))
	var end_x := int(ceil((center.x + half.x + pad) / cell_size))
	var start_y := int(floor((center.y - half.y - pad) / cell_size))
	var end_y := int(ceil((center.y + half.y + pad) / cell_size))

	for gx in range(start_x, end_x):
		for gy in range(start_y, end_y):
			var pos := Vector2(gx * cell_size, gy * cell_size)
			# Checkerboard shading for subtle floor texture.
			var col := floor_color_a if (gx + gy) % 2 == 0 else floor_color_b
			draw_rect(Rect2(pos, Vector2(cell_size, cell_size)), col, true)
			# Thin grid lines on top.
			draw_rect(Rect2(pos, Vector2(cell_size, cell_size)), grid_line_color, false, 1.0)


func _get_zoom() -> Vector2:
	if _camera:
		return _camera.zoom
	return Vector2.ONE
