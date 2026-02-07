# GRASP Information Expert

## What it is
Assign responsibility to the class that has the necessary information
to fulfill it.

## Core idea
The object that has the data should perform the related behavior.

## Benefits
- High cohesion
- Clear responsibility boundaries
- Rich domain model

## Example
OrderItem calculates its own subtotal because it knows price and quantity.
Order calculates total because it owns the items.
