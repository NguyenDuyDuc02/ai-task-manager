# Architecture

The application uses a modular monolith. HTTP controllers validate requests and delegate business work to services. AgentService orchestrates AI interactions. AIProvider adapts the chosen model API. ToolRegistry only exposes explicitly registered tools. Tools validate arguments and call Eloquent models. MySQL stores tasks, plans, conversations, messages and audit events.

The Agent must not execute arbitrary SQL. Write tools require user confirmation before execution.
