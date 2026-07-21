<?php
session_start();
require_once 'header.inc.php';
?>

<main> 
    <h2> OlivaRoots - Assignment 2</h2>
    <p><a href="products.php">Go to products Page</a></p>
    <section> 
        <h3> Test Account</h3>

        <article> 
            <h4> Customer Accounts</h4>
            <table border="1">

            <thead> 
                <tr> 
                    <th> Name</th>
                    <th> Email</th>
                    <th> Password</th>
                    <th> Role</th>

                </tr>
            </thead>
            <tbody>

                <tr>
                    <td> Abdallah Khairaldain</td>
                    <td> abd@gmail.com</td>
                    <td> 12345</td>
                    <td> Customer</td>

                </tr>

                  <tr>
                    <td> Naseer Waaled</td>
                    <td> nosrat@gmail.com</td>
                    <td> 12345</td>
                    <td> Customer</td>

                </tr>
            </tbody>
            </table>
        </article>

        <article> 
            <h4> Employee Account </h4>
            <table border="1">

            <thead> 
                <tr>

                    <th> Name</th>
                    <th> Email</th>
                    <th> Password</th>
                    <th> Role</th>
               </tr>
            </thead>
            <tbody>
                <tr>
                    <td> Jibreel Alhadar</td>
                    <td> aljeb@olivaroots.com</td>
                    <td> 12345</td>
                    <td> Employee</td>
                </tr>
            </tbody>
            </table>
        </article>

        <p><strong>Note:</strong> Passwords for pre-inserted accounts are temporary from the system (TEMP).
        Please use <a href="register.php">Register</a> to create new accounts with working passwords.</p>

    </section>
</main>
<?php require_once 'footer.inc.php'; ?>