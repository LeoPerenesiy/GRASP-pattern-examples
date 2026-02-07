# GRASP High Cohesion

## What it is
High Cohesion is a principle that encourages keeping related responsibilities
together within a single class.

## Goal
Each class should have a clear and focused purpose.

## Why
High cohesion makes code:
- Easier to understand
- Easier to maintain
- Less fragile to changes

## What to avoid
- Classes with unrelated responsibilities
- God objects

## Example
An Order class should manage order-related behavior only,
such as adding items and calculating totals,
and not handle persistence or messaging.
