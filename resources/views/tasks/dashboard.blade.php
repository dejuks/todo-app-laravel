<x-layout>
        <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="mb-4">Dashboard</h2>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <i class="fas fa-tasks"></i>
                            <h2>128</h2>
                            <p>Total Tasks</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <i class="fas fa-check-circle"></i>
                            <h2>84</h2>
                            <p>Completed</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <i class="fas fa-users"></i>
                            <h2>16</h2>
                            <p>Active Users</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <i class="fas fa-clock"></i>
                            <h2>24</h2>
                            <p>Pending Tasks</p>
                        </div>
                    </div>
                </div>

                <!-- Tasks Section -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span>Recent Tasks</span>
                                <button class="btn btn-sm btn-primary">Add New Task</button>
                            </div>
                            <div class="card-body">
                                <div class="task-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-1">Design new dashboard layout</h5>
                                        <span class="badge bg-primary badge-priority">High</span>
                                    </div>
                                    <p class="mb-1">Create a modern design for the admin dashboard with improved UX.</p>
                                    <small>Due: Today, 5:00 PM</small>
                                </div>
                                
                                <div class="task-item medium-priority">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-1">Update user documentation</h5>
                                        <span class="badge bg-warning badge-priority">Medium</span>
                                    </div>
                                    <p class="mb-1">Add new features to the user guide and documentation.</p>
                                    <small>Due: Tomorrow, 12:00 PM</small>
                                </div>
                                
                                <div class="task-item low-priority">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-1">Prepare quarterly report</h5>
                                        <span class="badge bg-success badge-priority">Low</span>
                                    </div>
                                    <p class="mb-1">Compile data and create presentation for quarterly review.</p>
                                    <small>Due: Sep 30, 2023</small>
                                </div>
                                
                                <div class="task-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-1">Fix login authentication issue</h5>
                                        <span class="badge bg-primary badge-priority">High</span>
                                    </div>
                                    <p class="mb-1">Some users are reporting problems with the login system.</p>
                                    <small>Due: Yesterday</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <span>Task Statistics</span>
                            </div>
                            <div class="card-body">
                                <canvas id="taskChart" height="250"></canvas>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <span>Recent Activity</span>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0">
                                        <small class="text-primary">John Doe</small> completed task "Update documentation"
                                        <br><small class="text-muted">2 hours ago</small>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <small class="text-primary">Jane Smith</small> added new task "Fix responsive issues"
                                        <br><small class="text-muted">5 hours ago</small>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <small class="text-primary">Mike Johnson</small> updated profile information
                                        <br><small class="text-muted">Yesterday</small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
    </x-layout>