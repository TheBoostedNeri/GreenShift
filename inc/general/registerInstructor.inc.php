<div class="inputField">
    <form action="php/registerInstructor.php" method="post">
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
                <label for="Surname"></label>
                <br>
                <input type="text" id="Surname" name="Surname" placeholder="Surname" required>
            </div>
            <div class="input">
                <label for="Email"></label>
                <br>
                <input type="text" id="Email" name="Email" placeholder="Email" required>
            </div>
            <br>
            <div class="input">
                <label for="Password"></label>
                <br>
                <input type="text" id="Password" name="Password" placeholder="Password" required>
            </div>
            <br>
            <div class="input">
                <label for="ConfirmPassword"></label>
                <br>
                <input type="text" id="ConfirmPassword" name="ConfirmPassword" placeholder="Repeat your password" required>
            </div>
        </div>
        <div class="inputBox">
            <div class="input">
                <label for="PhoneNumber"></label>
                <br>
                <input type="text" id="PhoneNumber" name="PhoneNumber" placeholder="Phone number" required>
            </div>
            <br>
            <div class="input">
                <label for="Address"></label>
                <br>
                <input type="text" id="Address" name="Address" placeholder="Address" required>
            </div>
            <br>
            <div class="input">
                <label for="LicensePlate"></label>
                <br>
                <input type="text" id="LicensePlate" name="LicensePlate" placeholder="License plate" required>
            </div>
            <br>
            <div class="input">
                <label for="CarModel"></label>
                <br>
                <input type="text" id="CarModel" name="CarModel" placeholder="Car model" required>
            </div>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
    <a class="navLink" href="index.php?page=registerClient">Register as Client</a>
</div>