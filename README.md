# Havenly Tails — Project Changes Summary

Short summary of all files created, updated, or removed in this project.

## Database & Models (`Model/`)
- **`Model/db.php`**: Added auto-creation for `rescue_requests` (with `share_phone`), `awareness_posts`, `vet_appointments`, `emergency_guides`, and `medical_guidance` tables.
- **`Model/User.php`**: Added `updateUserProfile()` (syncs `rescue_requests.user_email` if email changes) and `updateUserPassword()`.
- **`Model/Rescue.php`**: Fixed `db.php` include path and added `createRescueRequest()`, `getAllRescueRequests()`, `getRescueRequestsByUser()`, `getRescueRequestById()`, `updateRescueRequest()`, and `deleteRescueRequest()`.
- **`Model/Veterinarian.php`**: Fixed `db.php` include path and added CRUD/query functions for:
  - Healthcare Awareness (`createAwarenessPost`, `getAllAwarenessPosts`, `getAwarenessPostsByVet`, `updateAwarenessPost`, `deleteAwarenessPost`)
  - Emergency Care (`createEmergencyGuide`, `getAllEmergencyGuides`, `getEmergencyGuidesByVet`, `updateEmergencyGuide`, `deleteEmergencyGuide`)
  - Medical Guidance (`createMedicalGuidance`, `getAllMedicalGuidance`, `getMedicalGuidanceByVet`, `updateMedicalGuidance`, `deleteMedicalGuidance`)
  - Vets & Appointments (`getAllVets`, `getVetById`, `createVetAppointment`, `getVetAppointmentCounts`)

## Controllers (`Controller/`)
- **`Controller/AuthController.php`**: Clears any leftover `$_SESSION["user_license"]` when a general user logs in.
- **`Controller/ProfileController.php`**: Implemented `update_profile` and `change_password` actions for logged-in users.
- **`Controller/RescueController.php`**: Implemented `submit_rescue`, `edit_rescue`, and `delete_rescue` with image upload handling in `uploads/`.
- **`Controller/VetController.php`**:
  - Clears `$_SESSION["user_mail"]` when a vet logs in.
  - Implemented vet-only actions: `publish_awareness`, `edit_awareness`, `delete_awareness`, `publish_emergency`, `edit_emergency`, `delete_emergency`, `submit_guidance`, `edit_guidance`, `delete_guidance`.
  - Implemented `send_consultation` to save appointments and email the selected vet.
- **`Controller/send_mail.php`**: Standalone Gmail SMTP helper (`sendVetMail()`) using `ssl://smtp.gmail.com:465`.

## Views & Styles (`View/` & `css/`)
- **`View/dashboard.php` & `css/dashboard.css`**:
  - Displays a vertical Facebook-style feed combining Rescue Requests, Healthcare Awareness, Emergency Care Guidelines, and Medical Guidance.
  - Added `Contact` toggle on posts with **Send Mail** (Gmail compose) and conditional **Contact via WhatsApp** (when `share_phone` is enabled).
  - Updated `Home` link to `dashboard.php`, increased card/image sizing, and added `images/adopt_me_cat.gif` as a transparent fixed background.
- **`View/home.php`**: Updated `Home` navbar link to `dashboard.php`.
- **`View/req_submit.php`**: Added login session check, pointed form to `Controller/RescueController.php`, and added `"Want to share your phone number?"` (`share_phone`) checkbox.
- **`View/account_manage.php` & `css/account_manage.css`**: Implemented `My Posts` with inline Edit & Delete for general users' rescue requests and vets' awareness, emergency care, and medical guidance posts.
- **`View/edit_profile.php` & `css/edit_profile.css`**: Pre-filled user info (`fullname`, `email`, `phone`, `gender`) and wired form to `Controller/ProfileController.php`.
- **`View/change_password.php` & `css/change_password.css`**: Wired password change/reset form to `Controller/ProfileController.php`.
- **`View/vet_awareness.php`**: Restricted publishing to licensed vets (`$_SESSION["user_license"]`), removed dummy posts, and added inline Edit/Delete for a vet's own posts.
- **`View/vet_consultation.php`**: Replaced hardcoded dummy vets/messages with real vets from `vet_users`, doctor appointment counts, and consultation email submission.
- **`View/vet_guidance.php`**: Added vet-only Medical Guidance publish form and published guidance list with inline Edit/Delete.
- **`View/emergency_care.php`**: Added vet-only Emergency Care publish form and inline Edit/Delete for a vet's own guidelines.

## Removed Files
- Deleted `View/pet_problem_share.php` and `css/pet_problem_share.css`, and removed `Share Pet Problem` links from vet sidebars.
