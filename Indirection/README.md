# GRASP Indirection

## What it is
Indirection introduces an intermediate object between components
to reduce direct coupling.

## Goal
Decouple objects that would otherwise depend directly on each other.

## Why
Indirection helps:
- Reduce coupling
- Increase flexibility
- Improve testability

## Example
Instead of calling a payment gateway directly,
a service delegates payment logic to a PaymentProcessor
that acts as an intermediary.
