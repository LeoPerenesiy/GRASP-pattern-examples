# GRASP Pure Fabrication

## What it is
Pure Fabrication is a GRASP principle that suggests
introducing an artificial class when it improves
low coupling and high cohesion.

## Core idea
If no natural domain object fits a responsibility,
create a new one.

## Why
- Keeps domain models clean
- Reduces coupling
- Improves maintainability
- Simplifies testing

## Example
UserService is not a real domain concept,
but it coordinates user registration logic.
