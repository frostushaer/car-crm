# Car Rental CRM - Project Overview

## Project Summary

Car Rental CRM is a custom internal management system for handling customer registration, document verification, vehicle availability, rental booking workflow, agreement confirmation, vehicle assignment, reporting, and notifications.

The system is designed for rental company staff to manage day-to-day rental operations from a central admin dashboard.

## Business Context

The current business operates across:

- Sydney
- Brisbane

Known vehicle count:

- Sydney: 5 vehicles
- Brisbane: 2 vehicles

Vehicle categories currently mentioned:

- Sedan
- Premium Sedan
- SUV
- EV
- Premium SUV
- Van
- Hatch

## Goals

1. Centralize customer and booking operations.
2. Prevent double-booking using date-based availability logic.
3. Track customer document verification before booking confirmation.
4. Assign vehicles only after agreement approval.
5. Maintain booking history, customer history, and reports.
6. Support branch/location-based operations.
7. Provide admin notifications and booking confirmations.

## Main Modules

- Dashboard
- Customer Management
- Document Verification
- Vehicle Management
- Booking Management
- Agreement Workflow
- Vehicle Assignment
- Reports
- Notifications
- Settings

## User Roles

- Admin
- Location Manager
- Staff

## Core User Flow

1. Staff logs in.
2. Staff creates or selects a customer.
3. Customer documents are uploaded.
4. Documents are verified manually.
5. Rental dates are selected.
6. System checks vehicle availability.
7. Agreement is approved.
8. Vehicle is assigned.
9. Booking is confirmed.
10. Notifications are sent.
11. Staff tracks rental and booking status in dashboard.

## Key Data Areas

### Customer

- First name
- Last name
- Mobile number
- Email
- Driving licence number
- Address

### Documents

- Australian driving licence
- ID proof
- Overseas licence
- Customer photo

### Vehicle

- Registration number
- Category
- Branch
- Status
- Availability state

### Booking

- Pickup date
- Return date
- Booking status
- Agreement status
- Assigned vehicle
- Notes

## Reports

- Revenue
- Booking reports
- Vehicle utilization
- Rental reports
- Exportable customer and booking data

## Phase 1 Scope

- Internal admin/staff dashboard
- Customer registration
- Vehicle management
- Booking workflow
- Document verification
- Agreement handling
- Vehicle assignment
- Reporting basics
- Email notifications

## Out of Scope For Phase 1

- Public booking website
- Online payment integration
- Mobile app
- OCR/KYC automation
- Telematics/GPS integration
