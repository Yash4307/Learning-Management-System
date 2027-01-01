            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard Overview
                </h2>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <div class="stat-info">
                        <h3><?=count($teachers)?></h3>
                        <p>Total Teachers</p>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <i class="fas fa-check-circle"></i>
                    <div class="stat-info">
                        <h3><?=count($teachers)?></h3>
                        <p>Active Teachers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-school"></i>
                    <div class="stat-info">
                        <h3><?=count($classes)?></h3>
                        <p>Total Classes</p>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <i class="fas fa-clock"></i>
                    <div class="stat-info">
                        <h3><?=count($classes)?></h3>
                        <p>Active Classes</p>
                    </div>
                </div>
            </div>
            <div class="action-cards">
                <div class="action-card" data-go="teachers-csv">
                    <h3><i class="fas fa-file-csv"></i> Teachers CSV Upload</h3>
                    <p>Bulk upload fictional teachers with a demo CSV.</p>
                    <div class="card-actions">
                        <button class="card-btn csv-btn">
                            <i class="fas fa-upload"></i> Upload CSV
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="teacher">
                    <h3><i class="fas fa-user-plus"></i> Manual Teacher Entry</h3>
                    <p>Add individual teachers manually.</p>
                    <div class="card-actions">
                        <button class="card-btn manual-btn">
                            <i class="fas fa-pencil-alt"></i> Add Teacher
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="classes-csv">
                    <h3><i class="fas fa-file-csv"></i> Classes CSV Upload</h3>
                    <p>Create classes with all details: name, year, type, section, room, capacity.</p>
                    <div class="card-actions">
                        <button class="card-btn csv-btn">
                            <i class="fas fa-upload"></i> Upload CSV
                        </button>
                    </div>
                </div>
                <div class="action-card" data-go="class">
                    <h3><i class="fas fa-plus-circle"></i> Manual Class Creation</h3>
                    <p>Create classes manually with program type (UG/PG/Both) and section.</p>
                    <div class="card-actions">
                        <button class="card-btn manual-btn">
                            <i class="fas fa-plus-circle"></i> Create Class
                        </button>
</div>
</div>
</div>
