<?php
// =============================================
// FILE: profile.php
// PURPOSE: User profile management page
// Users can update their name and phone number
// Users can change their password (requires current password)
// Shows account summary and loyalty tier (static for demo)
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// =============================================
// UPDATE PROFILE - When user updates name or phone
// =============================================
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $stmt = $conn->prepare("UPDATE users SET fullname=?, phone=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['fullname'], $_POST['phone'], $user_id);
    $stmt->execute();
    $_SESSION['fullname'] = $_POST['fullname'];
    echo '<script>alert("Profile updated!"); window.location.href="profile.php";</script>';
}

// =============================================
// UPDATE PASSWORD - When user changes password
// Verifies current password first, then updates
// =============================================
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $check = $conn->query("SELECT password FROM users WHERE id=$user_id")->fetch_assoc();
    if(password_verify($_POST['current_password'], $check['password'])) {
        if($_POST['new_password'] === $_POST['confirm_password']) {
            $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed' WHERE id=$user_id");
            echo '<script>alert("Password changed!");</script>';
        } else echo '<script>alert("Passwords do not match!");</script>';
    } else echo '<script>alert("Current password incorrect!");</script>';
}
?>

<style>
/* ========== PROFILE PAGE STYLES ========== */

.profile-header-title {
    font-size: clamp(36px, 6vw, 52px);
    font-weight: 800;
    background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.header-accent {
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    border-radius: 4px;
    margin: 16px 0 20px 0;
}

.profile-subtitle-wrapper {
    max-width: 650px;
    margin: 0 0 0 0;
    position: relative;
}

.profile-subtitle-text {
    font-size: 16px;
    line-height: 1.6;
    color: #59413a;
    font-weight: 450;
    letter-spacing: -0.2px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.subtitle-icon {
    color: #872900;
    font-size: 18px;
    vertical-align: middle;
}

.profile-card {
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
}
.profile-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(135,41,0,0.1);
}

.save-btn {
    transition: all 0.2s ease;
    cursor: pointer;
    background: #872900;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 40px;
    font-weight: 700;
    width: 100%;
    margin-top: 28px;
}
.save-btn:hover {
    background: #ff6b35 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

.update-password-btn {
    background: #872900;
    border: none;
    color: white;
    padding: 14px;
    border-radius: 40px;
    font-weight: 700;
    width: 100%;
    margin-top: 24px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: block;
    text-align: center;
}
.update-password-btn:hover {
    background: #ff6b35 !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3) !important;
}

.signout-btn {
    transition: all 0.2s ease;
    cursor: pointer;
    padding: 10px 24px;
    border-radius: 40px;
    background: none;
    border: none;
    color: #ba1a1a;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.signout-btn:hover {
    background: #fee2e2 !important;
    color: #b91c1c !important;
}

.profile-input {
    transition: all 0.2s ease;
}
.profile-input:focus {
    outline: none;
    border-color: #872900;
    box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
    transform: translateY(-1px);
}

/* Desktop: side-by-side layout */
@media (min-width: 769px) {
    .profile-layout {
        display: grid !important;
        grid-template-columns: 0.8fr 1.2fr !important;
        gap: 32px !important;
    }
}

/* Mobile: stacked layout */
@media (max-width: 768px) {
    .profile-left, .profile-right { width: 100% !important; }
    .profile-layout { display: flex !important; flex-direction: column !important; gap: 24px !important; }
}
</style>

<main style="margin-top: 90px; min-height: 80vh;">
<div style="max-width: 1580px; margin: 0 auto; padding: 0 16px 60px 16px;">

    <!-- Premium Header -->
    <div style="margin-bottom: 48px;">
        <h1 class="profile-header-title">My Profile</h1>
        <div class="header-accent"></div>
        <div class="profile-subtitle-wrapper">
            <p class="profile-subtitle-text">
                <span class="material-symbols-outlined subtitle-icon">account_circle</span>
                Manage your culinary journey and account details.
            </p>
        </div>
    </div>

    <!-- Responsive Layout -->
    <div class="profile-layout">
        
        <!-- ============================================= -->
        <!-- LEFT COLUMN: Profile Card & Account Summary -->
        <!-- ============================================= -->
        <div class="profile-left">
            <!-- Profile Card with avatar and user info -->
            <div class="profile-card" style="background: white; border-radius: 28px; padding: 28px; text-align: center; margin-bottom: 24px; border: 1px solid #f0ece8;">
                <div style="width: 110px; height: 110px; background: linear-gradient(135deg, #af3800, #872900); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <span class="material-symbols-outlined" style="font-size: 55px; color: white;">person</span>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 800; letter-spacing: -0.3px;"><?php echo htmlspecialchars($user['fullname']); ?></h2>
                <p style="color: #8d7168; font-size: 13px; margin-bottom: 20px;">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                <div style="background: #fcf9f7; border-radius: 20px; padding: 18px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                        <span style="font-size: 12px; font-weight: 700;">LOYALTY TIER</span>
                        <span style="background: linear-gradient(135deg, #ffd700, #ffb347); padding: 4px 14px; border-radius: 30px; font-size: 11px; font-weight: 800;">GOLD</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="font-size: 12px; font-weight: 700;">TOTAL ORDERS</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: #872900;">42</span>
                    </div>
                </div>
            </div>

            <!-- Account Summary Card -->
            <div class="profile-card" style="background: white; border-radius: 28px; padding: 24px; border: 1px solid #f0ece8;">
                <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 20px;">Account Summary</h3>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 42px; height: 42px; background: #ffdbcf; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="color: #872900; font-size: 22px;">verified</span>
                        </div>
                        <div>
                            <p style="font-weight: 700;">Verified Email</p>
                            <p style="font-size: 12px; color: #8d7168;"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 42px; height: 42px; background: #ffdbcf; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="color: #872900; font-size: 22px;">payments</span>
                        </div>
                        <div>
                            <p style="font-weight: 700;">2 Saved Cards</p>
                            <p style="font-size: 12px; color: #8d7168;">Visa •••• 4242</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- RIGHT COLUMN: Account Settings, Security, Sign Out -->
        <!-- ============================================= -->
        <div class="profile-right">
            <!-- Account Settings Form -->
            <div class="profile-card" style="background: white; border-radius: 28px; padding: 28px; margin-bottom: 24px; border: 1px solid #f0ece8;">
                <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 24px;">Account Settings</h3>
                <form method="POST">
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px;">FULL NAME</label>
                            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" class="profile-input" style="width: 100%; padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; font-size: 15px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px;">EMAIL ADDRESS</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="width: 100%; padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; background: #fcf9f7; font-size: 15px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px;">PHONE NUMBER</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="profile-input" style="width: 100%; padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; font-size: 15px;">
                        </div>
                    </div>
                    <button type="submit" name="update_profile" class="save-btn">Save Changes</button>
                </form>
            </div>

            <!-- Security / Password Change Form -->
            <div class="profile-card" style="background: white; border-radius: 28px; padding: 28px; margin-bottom: 24px; border: 1px solid #f0ece8;">
                <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 24px;">Security</h3>
                <form method="POST">
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <input type="password" name="current_password" class="profile-input" placeholder="Current Password" style="padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; font-size: 14px;">
                        <input type="password" name="new_password" class="profile-input" placeholder="New Password" style="padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; font-size: 14px;">
                        <input type="password" name="confirm_password" class="profile-input" placeholder="Confirm Password" style="padding: 14px; border: 1px solid #e1bfb5; border-radius: 20px; font-size: 14px;">
                    </div>
                    <button type="submit" name="update_password" class="update-password-btn">Update Password</button>
                </form>
            </div>

            <!-- Sign Out Button -->
            <div style="text-align: center; margin-top: 8px;">
                <button onclick="location.href='logout.php'" class="signout-btn">
                    <span class="material-symbols-outlined" style="font-size: 18px;">logout</span> 
                    Sign Out
                </button>
            </div>
        </div>
    </div>
</div>
</main>

<?php include 'includes/footer.php'; ?>