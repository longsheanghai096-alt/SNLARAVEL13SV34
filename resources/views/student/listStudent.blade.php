<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    /* ================================
       PAGE
    ================================= */
    body {
        font-family: "Poppins", Arial, sans-serif;
        background: #f1f5f9;
    }
    /* ================================
       MAIN CONTAINER
    ================================= */
    .container {
        width: 100%;
        min-height: 100vh;
        padding: 60px 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background:
            radial-gradient(circle at top left, rgba(99, 102, 241, 0.25), transparent 35%),
            radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.25), transparent 35%),
            linear-gradient(135deg, #eef2ff, #f8fafc);
    }
    /* ================================
       CARD
    ================================= */
    .container h1 {
        width: 520px;
        padding: 30px 35px;
        background: #ffffff;
        color: #312e81;
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border-radius: 20px 20px 0 0;
        box-shadow:
            0 15px 35px rgba(15, 23, 42, 0.10);
    }
    /* ================================
       STUDENT ITEMS
    ================================= */
    .container li {
        width: 520px;
        list-style: none;
        padding: 8px 35px;
        background: #ffffff;
    }
    /* Bottom spacing */
    .container li:last-child {
        padding-bottom: 35px;
        border-radius: 0 0 20px 20px;
        box-shadow:
            0 15px 35px rgba(15, 23, 42, 0.10);
    }
    /* ================================
       STUDENT LINK
    ================================= */
    .container li a {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 60px;
        padding: 15px 20px;
        text-decoration: none;
        color: #334155;
        background: #f8fafc;
        font-size: 17px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        border-left: 5px solid #6366f1;
        border-radius: 12px;
        transition:
            transform 0.25s ease,
            background 0.25s ease,
            color 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
    }
    /* ================================
       HOVER
    ================================= */
    .container li a:hover {
        color: #ffffff;
        background: linear-gradient(135deg,
                #6366f1,
                #7c3aed);
        border-color: #6366f1;
        transform: translateY(-3px) translateX(5px);
        box-shadow:
            0 10px 22px rgba(99, 102, 241, 0.25);
    }
    /* ================================
       ACTIVE / CLICK
    ================================= */
    .container li a:active {
        transform: translateY(0) translateX(3px);
    }
    /* ================================
       RESPONSIVE
    ================================= */
    @media (max-width: 600px) {
        .container {
            padding: 30px 15px;
        }
        .container h1,
        .container li {
            width: 100%;
            max-width: 520px;
        }
        .container h1 {
            padding: 25px 20px;
            font-size: 22px;
        }
        .container li {
            padding-left: 20px;
            padding-right: 20px;
        }
        .container li a {
            min-height: 55px;
            font-size: 16px;
        }
    }
</style>

<div class="container">
    <h1>LIST STUDENTS INFORMATION FORM</h1>
    <li>
        <a href="{{ url('/student/1') }}">
            STUDENT 1
        </a>
    </li>
    <li>
        <a href="{{ url('/student/2') }}">
            STUDENT 2
        </a>
    </li>
    <li>
        <a href="{{ url('/student/3') }}">
            STUDENT 3
        </a>
    </li>
    <li>
        <a href="{{ url('/student/4') }}">
            STUDENT 4
        </a>
    </li>
</div>
```