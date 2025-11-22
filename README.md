# DevPath Generator
### Personal Learning Roadmap Generator

**DevPath Generator** is a modern, clean, and efficient PHP application designed to generate personalized learning roadmaps. Built with a focus on solid Object-Oriented Programming (OOP) principles and a flat-file JSON storage architecture, it offers a seamless experience without the need for a traditional database.

![Project Status](https://img.shields.io/badge/status-active-success.svg)
![PHP Version](https://img.shields.io/badge/php-8.0%2B-777BB4.svg)
![License](https://img.shields.io/badge/license-MIT-blue.svg)

---

## 🚀 Features

-   **Personalized Roadmaps**: Generates a week-by-week learning plan based on your selected goal, current skill level, and time availability.
-   **JSON-Based Storage**: Zero-config data persistence using local JSON files (`storage/`). No MySQL or PostgreSQL required.
-   **Progress Tracking**: Interactive checkboxes to mark tasks as complete, with a dynamic progress bar.
-   **Modern UI**: A sleek, dark-themed interface built with **TailwindCSS**.
-   **MVC Architecture**: Clean separation of concerns using Models, Views, and Controllers.
-   **Regenerate Capability**: Easily reset and regenerate your roadmap if your goals change.

## 🛠️ Tech Stack

-   **Backend**: PHP 8+ (Strict Typing, OOP)
-   **Frontend**: HTML5, TailwindCSS (via CDN)
-   **Storage**: JSON Flat Files
-   **Architecture**: Custom MVC (No Framework)

## 📂 Directory Structure

```
project-root/
├── public/
│   └── index.php          # Application Entry Point
├── src/
│   ├── Controllers/       # Request Handlers (Landing, Setup, Roadmap)
│   ├── Models/            # Data Structures (User, Task, Week, Roadmap)
│   ├── Services/          # Business Logic (Generator, Storage, Repository)
│   └── Views/             # HTML Templates
├── storage/               # JSON Data Files (topics, user, roadmap)
├── tests/                 # Verification Scripts
└── README.md              # Project Documentation
```

## ⚡ Installation & Usage

1.  **Clone the Repository** (or download the source code):
    ```bash
    git clone <repository-url>
    cd devpath-generator
    ```

2.  **Start the Local Server**:
    You can use PHP's built-in development server. Run the following command from the project root:
    ```bash
    php -S localhost:8000 -t public
    ```

3.  **Access the Application**:
    Open your web browser and navigate to:
    [http://localhost:8000](http://localhost:8000)

## 🧪 Verification

To verify the backend logic without using the browser, run the included test script:

```bash
php tests/verify_flow.php
```

## 📝 How It Works

1.  **Landing Page**: Introduction to the generator.
2.  **Setup**: Input your learning goal (e.g., PHP Backend), level (Beginner/Intermediate/Advanced), daily hours, and duration.
3.  **Generation**: The `RoadmapGenerator` service calculates the distribution of topics from `topics.json` across the specified weeks.
4.  **Tracking**: Your progress is saved to `roadmap.json` whenever you check a box.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
