# GRASP Creator

## What it is
Creator is a principle that determines which class should be responsible
for creating instances of another class.

## Responsibility
A class should create another class if it:
- Contains it
- Aggregates it
- Closely uses it
- Manages its lifecycle

## Why
This keeps object creation close to where the object is used,
resulting in lower coupling and better cohesion.

## Example
An Order creates OrderItem objects because it aggregates and manages them.
