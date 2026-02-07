# GRASP Low Coupling

## What it is
Low Coupling means minimizing dependencies between classes.

## Core idea
Classes should depend on as few other classes as possible,
and preferably on abstractions.

## Benefits
- Easier maintenance
- Better testability
- Higher flexibility

## Example
OrderService depends on PaymentProcessor interface,
not on a concrete payment implementation.
