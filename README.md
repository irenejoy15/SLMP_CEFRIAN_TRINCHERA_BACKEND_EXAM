<h1>BACKEND EXAM</h1>
<br>
<h3>1st Step: See the Typicode.com and Import Json for API Testing</h3>
<p>- Created by adding repository on github and access via url https://my-json-server.typicode.com/irenejoy15/slmp_json/posts</p>
<br>
<p>- Download SLMP.json from https://drive.google.com/drive/u/1/folders/1jTSABrfCTi4-RRucr54-ZaJjLc07ZjTm</p>
<br>
<p>- Import JSON to POSTMAN</p>

<h3>2nd Step: Clone Code Via Github and copy to xampp or other php local web server and create database to local server</h3>
<p>- Created by adding reposiory on github and access via url https://my-json-server.typicode.com/irenejoy15/slmp_json/posts</p>
<p>- Copy Clone to your directory and change env file connection</p>
<p>- Migrate your database using php artisan migrate</p>

<h3>Third Step: Register User </h3>
<p>- Register a user using Bruno or Postman - POST</p>
<p>- URL: http://localhost/slmp_backend_exam/public/api/create-user 
    <br>
    - body: JSON
    <br>
    <pre>
        {
            "name":"sample",
            "email" : "sample@gmail.com",
            "password": "sample"
        }
    </pre>
</p>

<h3>Fourth Step: Login User </h3>
<p>- Login user using Bruno or Postman - POST</p>
<p>- URL: http://localhost/slmp_backend_exam/public/api/login
    <br>
    - body: JSON in Bruno or Postman
    <br>
    <pre>
        {
          "email" : "test1@gmail.com",
          "password": "admin1234"
        }
    </pre>
    - sample response
    <pre>
        {
          "token": "1|MbT5HSxwN6Cn57oP15tNInhYGqiPZD2nkI4f75pI9c259b75",
          "userId": 1,
          "name": "sample",
          "expiresIn": 3600
        }
    </pre>    
</p>

<h3>Fifth Step: Create Post </h3>
<p>- Create a post using Bruno or Postman - POST</p>
<p>- URL: http://localhost/slmp_backend_exam/public/api/posts
    <br>
    - Auth: Choose Bearer Token in Bruno or Postman
    <br>
    - Copy token response from login and paste to Bearer field
    <br>
    <pre>
        {
          "email" : "test1@gmail.com",
          "password": "admin1234"
        }
    </pre>
    - body: JSON in Bruno or Postman
    <pre>
        {
          "title":"TEST POST"
        }
    </pre>    
</p>

<h3>Six Step: Create Post </h3>
<p>- See all post using Bruno or Postman - GET</p>
<p>- URL: http://localhost/slmp_backend_exam/public/api/posts
    <br>
    - Auth: Choose Bearer Token in Bruno or Postman
    <br>
    - Copy token response from login and paste to Bearer field
    <br>
    <pre>
        {
          "email" : "test1@gmail.com",
          "password": "admin1234"
        }
    </pre>  
</p>

<h3>OTHER ROUTES</h3>
<p>- See all post using Bruno or Postman - GET</p>
<p>
    - LIST ALL USERS - http://localhost/slmp_backend_exam/public/api/users?search&pagesize=10&page=1
    <br>
    - SHOW USER - http://localhost/slmp_backend_exam/public/api/user/1
    <br>
    - UPDATE USER - http://localhost/slmp_backend_exam/public/api/update-user
</p>



