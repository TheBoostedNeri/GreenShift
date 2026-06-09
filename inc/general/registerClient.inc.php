    <div class="inputField">
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['Error'])) {
            echo '<div class="error-message">';
            echo htmlspecialchars($_SESSION['Error']);
            echo '</div>';
            unset($_SESSION['Error']); // IMPORTANT: clear after showing
        }

        if (!empty($_SESSION['Success'])) {
            echo '<div class="success-message">';
            echo htmlspecialchars($_SESSION['Success']);
            echo '</div>';
            unset($_SESSION['Success']);
        }
        ?>
        <form action="php/registerclient.php" method="post">
            <div class="inputBox">
                <div class="input">
                    <label for="FirstName"></label>
                    <br>
                    <input type="text" id="FirstName" name="FirstName" placeholder="First name" required>
                </div>
                <br>
                <div class="input">
                    <label for="Infix"></label>
                    <br>
                    <input type="text" id="Infix" name="Infix" placeholder="Infix">
                </div>
                <br>
                <div class="input">
                    <label for="LastName"></label>
                    <br>
                    <input type="text" id="LastName" name="LastName" placeholder="LastName" required>
                </div>
            </div>
            <div class="inputBox">
                <div class="input">
                    <label for="Email"></label>
                    <br>
                    <input type="email" id="Email" name="Email" placeholder="Email" required>
                </div>
                <br>
                <div class="input">
                    <label for="Password"></label>
                    <br>
                    <input type="password" id="Password" name="Password" placeholder="Password" required>
                </div>
                <br>
                <div class="input">
                    <label for="ConfirmPassword"></label>
                    <br>
                    <input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Repeat your password" required>
                </div>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        <a class="navLink" href="?page=general/registerInstructor">Register as Instructor</a>
    </div>
