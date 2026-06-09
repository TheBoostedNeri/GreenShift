<div class="inputField">
    <form action="php/registerinstructor.php" method="post">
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
            <div class="input">
                <label for="Email"></label>
                <br>
                <input type="text" id="Email" name="Email" placeholder="Email" required>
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
        <div class="inputBox">
            <div class="input">
                <label for="PhoneNumber"></label>
                <br>
                <input type="tel" id="PhoneNumber" name="PhoneNumber" placeholder="Phone number" required pattern="[0-9]{10}" maxlength="10">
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
    <a class="navLink" href="?page=general/registerClient">Register as Client</a>
</div>
