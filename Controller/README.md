# GRASP Controller

## What it is
A Controller is an object that receives a system event (for example, a user request)
and delegates the execution of business logic to domain objects or services.

## Responsibility
- Handle system events
- Coordinate the workflow
- Delegate business logic

## What it should NOT do
- Contain business rules
- Manipulate domain state directly

## When to use
When an external actor (UI, API, CLI) triggers a use case.

## Example
The Controller receives a request and calls the appropriate domain object
to perform the required operation.
