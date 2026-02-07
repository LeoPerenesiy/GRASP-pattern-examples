# GRASP Protected Variations

## What it is
Protected Variations is a GRASP principle that protects a system
from changes by isolating unstable or variable parts behind stable abstractions.

## Core idea
Identify points of variation and encapsulate them using interfaces.

## Why
- Changes affect fewer parts of the system
- Code becomes easier to maintain
- Dependencies are reduced
- Testing becomes simpler

## Example
Logging is a typical point of variation:
it may change from file logging to console, database, or external services.

UserService depends on the Logger interface,
not on a concrete logging implementation.

## Result
UserService remains unchanged
even if the logging mechanism changes.
