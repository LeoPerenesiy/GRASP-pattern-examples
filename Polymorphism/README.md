# GRASP Polymorphism

## What it is
Polymorphism allows different objects to respond to the same message
in different ways.

## Core idea
Instead of using conditional logic based on type,
delegate behavior to polymorphic objects.

## Benefits
- Eliminates complex conditionals
- Improves extensibility
- Reduces coupling

## Example
PaymentService works with PaymentMethod interface,
while concrete payment logic is implemented in subclasses.
