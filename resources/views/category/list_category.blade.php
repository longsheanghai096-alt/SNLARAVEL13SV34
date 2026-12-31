<style>
    .container {
        max-width: 600px;
        margin: 40px auto;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        font-family: Arial, sans-serif;
    }

    .container h1 {
        margin: 0 0 20px;
        padding-bottom: 12px;
        font-size: 22px;
        color: #1e293b;
        text-align: center;
        border-bottom: 2px solid #3b82f6;
    }

    .container li {
        list-style: none;
        margin-bottom: 10px;
    }

    .container li a {
        display: block;
        padding: 12px 16px;
        color: #1e293b;
        text-decoration: none;
        background: #f1f5f9;
        border-left: 4px solid #3b82f6;
        border-radius: 4px;
        transition: background 0.2s, transform 0.2s;
    }

    .container li a:hover {
        background: #dbeafe;
        transform: translateX(4px);
    }

    #result {
        margin-top: 16px;
        padding: 10px 16px;
        font-weight: bold;
        color: #1e293b;
        background: #dbeafe;
        border-radius: 4px;
    }

    #result:empty {
        display: none;
    }
</style>
<div class="container">
    <h1>LIST CATEGORY INFORMATION FORM</h1>
    <li>
        <a href="{{ url('/category/1') }}" onclick="showCategory(1)">Category 1</a>
    </li>
    <li>
        <a href="{{ url('/category/2') }}" onclick="showCategory(2)">Category 2</a>
    </li>
    <li>
        <a href="{{ url('/category/3') }}" onclick="showCategory(3)">Category 3</a>
    </li>
    <li>
        <a href="{{ url('/category/4') }}" onclick="showCategory(4)">Category 4</a>
    </li>

    <p id="result"></p>

    <script>
        function showCategory(id) {
            document.getElementById('result').innerText = 'Category ID = ' + id;
        }
    </script>
</div>