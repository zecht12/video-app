# VidApp Mediatama - Sistem Manajemen & Akses Video

![VidApp Mediatama Dev](public/screenshot/Screenshot_20260520_141552.png)

**Description**: An integrated web application designed to securely manage video catalogs and control user access. This system provides a centralized platform with a Role-Based Access Control (RBAC) architecture. Administrators have full authority to manage users, categorize content, upload large media files, and dynamically approve or reject customer requests to watch locked videos. Each approved request is bound by a strict, customizable expiration time limit (Expired At) to ensure digital asset security.

**Source Code**: [GitHub Repository](https://github.com/zecht12/video-app.git)


**Technologies**:
<br />
<img src="https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"/>
<img src="https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
<img src="https://img.shields.io/badge/bootstrap-%238511FA.svg?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap"/>
<img src="https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
<br />
<br />

## 🌟 Detailed Features

### 👨‍💼 Admin Panel Capabilities
1. **Interactive Dashboard**: Real-time statistical overview displaying the total number of registered customers, uploaded videos, and pending access requests.
2. **Customer Management (CRUD)**: Full administrative control to securely add, view, edit, and delete customer accounts.
3. **Category Management (CRUD)**: Dynamic categorization system to keep video content highly organized and easily searchable.
4. **Video Asset Management (CRUD)**: Robust upload system supporting large media formats (`.mp4`, `.mkv`, `.avi`). Includes automatic file size validation (up to 50MB/100MB based on server config) and secure local storage integration.
5. **Access Request Authorization**: A dedicated approval hub where admins can review viewing requests from customers. Admins can reject requests or approve them by setting a precise `datetime-local` expiration limit, after which the video automatically locks again.

### 👤 Customer Panel Capabilities
1. **Secure Authentication**: Complete Login and Registration system with session management.
2. **Interactive Video Catalog**: A clean, grid-based UI allowing customers to browse all available video assets and their respective categories.
3. **Frictionless Request System**: Customers can request access to restricted videos with a single click. The UI dynamically changes button states (e.g., "Request Access", "Waiting for Approval", "Watch Video") based on their current authorization status.
4. **Integrated Media Player**: Once approved, customers gain access to a dedicated viewing page (`videos.show`) featuring an embedded HTML5 video player. The system actively verifies the `expires_at` timestamp before rendering the video.

<br />

## 🚀 Step-by-Step Installation Guide

To run this application properly in your local development environment, please follow these detailed steps:

**1. Clone the Repository & Install Dependencies**
```bash
git clone https://github.com/zecht12/video-app.git
cd vidapp-app

# Install PHP dependencies via Composer
composer install
