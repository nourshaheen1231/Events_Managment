🏗️ Project Overview

This project is a complete event management backend built with Laravel. It enables administrators to create and manage events such as parties, exhibitions, and conferences, while allowing users to register, view upcoming and past events, and cancel their registrations. The system enforces role-based access control, validates all inputs, and uses caching to optimize event listing performance. It also dispatches custom events for extensibility and future integrations.

✨ Features
🔐 Admin Capabilities

 Create new events with full details (name, description, location, seats, price, date)
 Edit existing events with partial updates
 Delete events and dispatch custom DeletingEvent
 View list of users registered for a specific event
 Remove users from events

🙋‍♂️ User Capabilities

 View all available events
 View detailed information for a specific event
 Register for events (with seat availability and date checks)
 Cancel registration before the event starts
 View upcoming and past registered events
