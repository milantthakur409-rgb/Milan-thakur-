# Zombie Outbreak

An original **2D mobile zombie survival game** built with **Godot 4.x**, designed
Android-first with touch controls and optimized for low/mid-range phones.

This repository is being built in **stages**. Everything here is original —
placeholder art is simple procedural/vector graphics, and there are no
copyrighted characters, sounds, or logos.

---

## ✅ Stage 1 — Player movement + mobile joystick + camera + basic map

This is the first playable build. What works right now:

- **Top-down player** (`CharacterBody2D`) that moves smoothly with acceleration
  and rotates to face the direction of travel.
- **Virtual joystick** (left thumb) — a reusable, multi-touch-safe control that
  supports both *dynamic* (appears where you touch) and *fixed* placement.
- **Follow camera** with position smoothing.
- **Basic arena map** — a procedurally-drawn grid floor with a visible border
  and solid boundary walls so the player stays inside the arena.
- **Desktop testing fallback** — WASD / arrow keys move the player, and mouse
  input emulates touch so the joystick works without a touchscreen.

Later stages (zombies, shooting, waves, weapons, bosses, menus, shop, save
system, polish, Android optimization, and Google Play + monetization) build on
top of this foundation.

---

## ▶️ How to run

1. Install **Godot 4.x** (standard build, GDScript) from <https://godotengine.org>.
2. Open the Godot Project Manager → **Import** → select
   `zombie-outbreak/project.godot`.
3. The first open imports the placeholder assets automatically.
4. Press **F5** (Play). The `Main` scene launches.

**Controls**
- *Touch / mobile:* drag anywhere on the **left half** of the screen to move.
- *Desktop:* click-drag on the left half (emulated touch), **or** use
  `WASD` / arrow keys.

### Try it on an Android phone
1. In Godot: **Editor → Manage Export Templates** → download templates.
2. **Project → Export → Add… → Android**, set a package name, then
   **Export Project** (or use *Remote Deploy* / *One-click deploy* with a USB
   device in developer mode).

---

## 🗂️ Project structure

```
zombie-outbreak/
├── project.godot              # Portrait 720×1280, GL-compat renderer, touch input
├── icon.svg                   # Placeholder app icon
├── assets/
│   ├── sprites/
│   │   └── player.svg         # Placeholder top-down survivor
│   └── ui/
│       ├── joystick_base.svg  # Joystick outer ring
│       └── joystick_knob.svg  # Joystick thumb knob
├── scenes/
│   ├── main/Main.tscn         # Play scene root (world + player + HUD)
│   ├── player/Player.tscn     # Player body, sprite, collision, camera
│   └── ui/
│       ├── VirtualJoystick.tscn
│       └── HUD.tscn           # Screen-space overlay (holds the joystick)
└── scripts/
    ├── player/player.gd       # Movement + facing
    ├── ui/virtual_joystick.gd # Reusable touch joystick (signals out)
    └── world/
        ├── main.gd            # Wires HUD → player, camera → ground
        └── ground.gd          # Procedural grid floor renderer
```

### Scene hierarchy (`Main.tscn`)

```
Main (Node2D, main.gd)
├── Ground (Node2D, ground.gd)      # procedural floor, z_index -100
├── ArenaBorder (Line2D)            # visible arena edge
├── Walls (StaticBody2D)            # 4 boundary colliders
│   ├── Top / Bottom / Left / Right (CollisionShape2D)
├── Player (Player.tscn instance)
│   ├── Sprite (Sprite2D)
│   ├── Collision (CollisionShape2D)
│   └── Camera2D (smoothed follow)
└── HUD (HUD.tscn instance, CanvasLayer)
    └── MoveJoystick (VirtualJoystick, left half of screen)
```

---

## 🎯 Design notes

- **Portrait 720×1280** design resolution with `canvas_items` stretch + `expand`
  aspect, so it adapts to any phone resolution / aspect ratio.
- **GL Compatibility** renderer for broad low-end Android GPU support.
- **Reusable joystick:** emits `drag_changed(vector)` — the same scene will drive
  the right-thumb aim control in a later stage.
- **Procedural floor:** no bitmap tilesheet needed yet; only draws cells around
  the camera, keeping it cheap on large arenas.

---

## 🛣️ Roadmap

| Stage | Focus |
|------:|-------|
| **1** | ✅ Player movement + joystick + camera + map |
| 2 | Zombie spawning + AI + player health |
| 3 | Shooting + bullets + hit detection + zombie death |
| 4 | Waves + score + coins + XP |
| 5 | Weapons + reload + upgrades |
| 6 | Boss + special zombie types |
| 7 | Menus + shop + save system |
| 8 | Sound + VFX + animations + polish |
| 9 | Android optimization + testing |
| 10 | Google Play release + monetization (rewarded/interstitial ads, IAP) |
