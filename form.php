<form method="POST" action="home.php">
    <!-- Hidden input to pass the program feature type (Event) -->
    <input type="hidden" name="feature_type" value="<?php echo isset($feature_type) ? $feature_type : 'Event'; ?>">

    <!-- Full Name Field -->
    <div class="mb-3">
        <label for="user_name" class="form-label">Full Name</label>
        <input type="text" class="form-control" name="user_name" required>
    </div>

    <!-- Email Field -->
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>

    <!-- Phone Field -->
    <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="text" class="form-control" name="phone" required>
    </div>

    <!-- Message Field (Optional) -->
    <div class="mb-3">
        <label for="message" class="form-label">Message (Optional)</label>
        <textarea class="form-control" name="message" rows="4"></textarea>
    </div>

    <!-- Event Date Field -->
    <div class="mb-3">
        <label for="event_date" class="form-label">Event Date</label>
        <input type="date" class="form-control" name="event_date" required>
    </div>

    <!-- Event Time Field -->
    <div class="mb-3">
        <label for="event_time" class="form-label">Event Time</label>
        <input type="time" class="form-control" name="event_time" required>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary w-100">Register</button>
</form>
