            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard Overview
                </h2>
            </div>
            <div class="welcome-card">
                <h3><?=h($greeting)?>, <?=h($u["name"])?>! 👋</h3>
                <p>Welcome to your student dashboard. Track your assignments, study materials, and submissions.</p>
                <div class="date-time-container">
                    <span class="date-badge">
                        <i class="far fa-calendar-alt"></i> <?=h($date)?>
                    </span>
                    <span class="time-badge">
                        <i class="far fa-clock"></i> <?=h($time)?>
                    </span>
                </div>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-id-card"></i>
                    <div class="stat-info">
                        <h3><?=h($ref)?></h3>
                        <p>Student ID</p>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <i class="fas fa-hashtag"></i>
                    <div class="stat-info">
                        <h3><?=h($roll)?></h3>
                        <p>Roll Number</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-info">
                        <h3><?=count($peers)?></h3>
                        <p>Classmates</p>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <i class="fas fa-tasks"></i>
                    <div class="stat-info">
                        <h3><?=count($tasks)?></h3>
                        <p>Assignments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-book"></i>
                    <div class="stat-info">
                        <h3><?=count($materials)?></h3>
                        <p>Materials</p>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <i class="fas fa-check-circle"></i>
                    <div class="stat-info">
                        <h3><?=count($submitted)?></h3>
                        <p>Submitted</p>
                    </div>
                </div>
            </div>

            <h3>
                <i class="fas fa-bolt"></i>
                Quick Actions
            </h3>
            <div class="action-cards">

                <div class="action-card" data-go="assignments">
                    <h3><i class="fas fa-tasks"></i> Pending Assignments</h3>
                    <p>You have <strong><?=$pending?></strong> pending assignment<?=$pending===1?'':'s'?> to complete.</p>
                    <div class="card-actions">
                        <button class="card-btn primary-btn">
                            <i class="fas fa-eye"></i> View Assignments
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="materials">
                    <h3><i class="fas fa-book"></i> Study Materials</h3>
                    <p>Access <strong><?=count($materials)?></strong> study material<?=count($materials)===1?'':'s'?> for your class.</p>
                    <div class="card-actions">
                        <button class="card-btn secondary-btn">
                            <i class="fas fa-book-open"></i> Browse Materials
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="tests">
                    <h3><i class="fas fa-pencil-alt"></i> MCQ Tests</h3>
                    <p>Take tests and view your results and performance.</p>
                    <div class="card-actions">
                        <button class="card-btn primary-btn">
                            <i class="fas fa-pencil-alt"></i> Take Tests
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="submissions">
                    <h3><i class="fas fa-history"></i> My Submissions</h3>
                    <p>Track your submitted assignments and view feedback from teachers.</p>
                    <div class="card-actions">
                        <button class="card-btn secondary-btn">
                            <i class="fas fa-eye"></i> View Submissions
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="classmates">
                    <h3><i class="fas fa-users"></i> Classmates</h3>
                    <p>Connect with <strong><?=count($peers)?></strong> classmate<?=count($peers)===1?'':'s'?> in your class.</p>
                    <div class="card-actions">
                        <button class="card-btn primary-btn">
                            <i class="fas fa-users"></i> View Classmates
                        </button>
                    </div>
                </div>

                <div class="action-card" data-go="profile">
                    <h3><i class="fas fa-user-circle"></i> My Profile</h3>
                    <p>View and manage your personal information and account details.</p>
                    <div class="card-actions">
                        <button class="card-btn secondary-btn">
                            <i class="fas fa-user"></i> View Profile
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="logout">
                    <h3><i class="fas fa-sign-out-alt"></i> Logout</h3>
                    <p>Securely sign out from your student account.</p>
                    <div class="card-actions">
                        <button class="card-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
</div>
</div>
</div>
