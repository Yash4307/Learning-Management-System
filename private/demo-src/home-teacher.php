                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard Overview
                    </h2>
                </div>
                <div class="welcome-card">
                    <h3><?=h($greeting)?>, <?=h($u["name"])?>! 👋</h3>
                    <p>You are logged in as a Teacher. Manage your classes, assignments, and study materials.</p>
                    <div class="date-badge">
                        <i class="far fa-calendar"></i> <?=h($date)?>
                    </div>
                </div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-id-card"></i>
                        <div class="stat-info">
                            <h4><?=h($ref)?></h4>
                            <p>Teacher ID</p>
                        </div>
                    </div>
                    <div class="stat-card secondary">
                        <i class="fas fa-building"></i>
                        <div class="stat-info">
                            <h4><?=h($department)?></h4>
                            <p>Department</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-calendar-check"></i>
                        <div class="stat-info">
                            <h4><?=count($classes)?></h4>
                            <p>My Classes</p>
                        </div>
                    </div>
                    <div class="stat-card secondary">
                        <i class="fas fa-users"></i>
                        <div class="stat-info">
                            <h4><?=count($students)?></h4>
                            <p>Total Students</p>
                        </div>
                    </div>
                </div>
                <h3>
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h3>
                <div class="action-cards">
                    <div class="action-card" data-go="classes">
                        <h4><i class="fas fa-book"></i> View Classes</h4>
                        <p>Check your assigned classes and manage students.</p>
                        <div class="card-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-eye"></i> View Classes
                            </button>
                        </div>
                    </div>
                    <?php if($mentors):?>
                    <div class="action-card" data-go="csv">
                        <h4><i class="fas fa-upload"></i> Upload CSV</h4>
                        <p>Add multiple students at once via CSV file.</p>
                        <div class="card-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload CSV
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="enroll">
                        <h4><i class="fas fa-user-plus"></i> Add Student</h4>
                        <p>Manually add a single student to your class.</p>
                        <div class="card-actions">
                            <button class="btn btn-success">
                                <i class="fas fa-plus"></i> Add Student
                            </button>
                        </div>
                    </div>
                    <?php endif ?>
                    <div class="action-card" data-go="material">
                        <h4><i class="fas fa-book"></i> Add Material</h4>
                        <p>Upload study materials for your students.</p>
                        <div class="card-actions">
                            <button class="btn btn-info">
                                <i class="fas fa-upload"></i> Add Material
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="task">
                        <h4><i class="fas fa-tasks"></i> Add Assignment</h4>
                        <p>Create new assignments for your classes.</p>
                        <div class="card-actions">
                            <button class="btn btn-assignment">
                                <i class="fas fa-plus"></i> Add Assignment
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="tests">
                        <h4><i class="fas fa-pencil-alt"></i> MCQ Tests</h4>
                        <p>Create and manage MCQ tests for your classes.</p>
                        <div class="card-actions">
                            <button class="btn btn-mcq">
                                <i class="fas fa-pencil-alt"></i> Go to MCQ Tests
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="reports">
                        <h4><i class="fas fa-chart-bar"></i> Analytics</h4>
                        <p>View test performance analytics and student results.</p>
                        <div class="card-actions">
                            <button class="btn btn-analytics">
                                <i class="fas fa-chart-bar"></i> View Analytics
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="profile">
                        <h4><i class="fas fa-user-circle"></i> View Profile</h4>
                        <p>Check your personal information and account details.</p>
                        <div class="card-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-user"></i> View Profile
                            </button>
                        </div>
                    </div>
                    <div class="action-card" data-go="logout">
                        <h4><i class="fas fa-sign-out-alt"></i> Logout</h4>
                        <p>Securely sign out from your teacher account.</p>
                        <div class="card-actions">
                            <button class="btn btn-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
</div>
</div>
</div>
