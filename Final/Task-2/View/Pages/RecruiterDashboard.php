<?php
include "../../Controller/RecruiterDashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter AI Dashboard</title>
    <link rel="stylesheet" href="../Design/Style.css">
    </head>
<body>
<script>
window.SERVER_PROFILE = <?php echo json_encode($profileData, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
</script>


<div class="dashboard-card">

    <div class="top-header">
        <div class="header-title">
            <h2>Recruiter AI Dashboard</h2>
            <p>Role: Senior Developer Positions &nbsp;|&nbsp; Logged in as: <strong><?php echo htmlspecialchars($loggedInUser); ?></strong> &nbsp; <a href="Logout.php" style="color:#2563eb; font-weight:600;">Logout</a></p>
        </div>
        <div class="nav-toggle">
            <button class="tab-btn active" onclick="switchTab('applicants', this)">Applicants</button>
            <button class="tab-btn" onclick="switchTab('ai', this)">AI Assistant</button>
            <button class="tab-btn" onclick="switchTab('jobPost', this)">Job Post</button>
            <button class="tab-btn" onclick="switchTab('profile', this)">Profile</button>
        </div>
    </div>

    <div id="tab-applicants" class="tab-content active">

        <div class="filter-bar">
            <div class="filter-pills">
                <button class="filter-pill active" onclick="filterCandidates('All', this)">All</button>
                <button class="filter-pill" onclick="filterCandidates('Shortlisted', this)">Shortlisted</button>
                <button class="filter-pill" onclick="filterCandidates('Pending', this)">Pending</button>
                <button class="filter-pill" onclick="filterCandidates('Rejected', this)">Rejected</button>
            </div>

            <select id="sortSelect" class="sort-select" onchange="sortCandidates()">
                <option value="highToLow">Highest Match &#9662;</option>
                <option value="lowToHigh">Lowest Match &#9662;</option>
            </select>
        </div>

        <div class="candidate-list" id="candidateList"></div>

        <div class="detail-panel" id="detailPanel"></div>

        <div class="chart-card">
            <div class="chart-title">Candidate Match Scores</div>
            <div class="chart-grid">
                <div class="y-axis">
                    <span>100</span>
                    <span>50</span>
                    <span>0</span>
                </div>
                <div class="chart-body">
                    <div class="chart-bars" id="chartBars"></div>
                    <div class="x-axis" id="xAxis"></div>
                </div>
            </div>
        </div>

    </div>

    <div id="tab-ai" class="tab-content">
        <div class="ai-card">
            <h3>AI Job Description Optimizer</h3>
            <p class="subtitle">Generate automated skill criteria or adjust candidate weighting thresholds.</p>

            <form onsubmit="applyAICriteria(event)">
                <div class="form-group">
                    <label for="positionTitle">Position Title</label>
                    <input type="text" id="positionTitle" class="form-input" value="Senior React / Node.js Lead">
                </div>

                <div class="form-group">
                    <label for="requiredSkills">Required Skills (Comma Separated)</label>
                    <textarea id="requiredSkills" class="form-textarea">React, Node.js, Express, MongoDB, Docker, AWS</textarea>
                </div>

                <button type="submit" class="btn-submit">Apply Criteria & Recalculate</button>
            </form>
        </div>
    </div>

    <div id="tab-jobPost" class="tab-content">
        <div class="job-post-card">
            <h3>Create & Manage Job Vacancies</h3>
            <p class="subtitle">Post new job openings, specify skill requirements, locations, salary, and active vacancies.</p>

            <form id="jobPostForm" onsubmit="handleJobSubmit(event)" novalidate>
                <div class="form-group">
                    <label for="jobTitleInput">Job Title</label>
                    <input type="text" id="jobTitleInput" class="form-input" placeholder="e.g. Full Stack Engineer">
                    <div id="jobTitleError" class="error-text"></div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobLocationInput">Location</label>
                        <input type="text" id="jobLocationInput" class="form-input" placeholder="e.g. Remote / Dhaka">
                        <div id="jobLocationError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobSalaryInput">Salary Range</label>
                        <input type="text" id="jobSalaryInput" class="form-input" placeholder="e.g. $1,000 - $1,500">
                        <div id="jobSalaryError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobVacancyInput">Vacancy Count</label>
                        <input type="number" id="jobVacancyInput" class="form-input" placeholder="e.g. 2" min="1">
                        <div id="jobVacancyError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobExperienceInput">Experience Required</label>
                        <input type="text" id="jobExperienceInput" class="form-input" placeholder="e.g. 2 Years or N/A">
                        <div id="jobExperienceError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobTypeInput">Job Type</label>
                        <select id="jobTypeInput" class="form-select">
                            <option value="">Select Job Type</option>
                            <option value="Internship">Internship</option>
                            <option value="Full-Time Job">Full-Time Job</option>
                            <option value="Part-Time Job">Part-Time Job</option>
                        </select>
                        <div id="jobTypeError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobDeadlineInput">Deadline (Calendar)</label>
                        <input type="date" id="jobDeadlineInput" class="form-input">
                        <div id="jobDeadlineError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jobSkillsInput">Required Skills (Comma Separated)</label>
                    <input type="text" id="jobSkillsInput" class="form-input" placeholder="e.g. React, Node.js, Docker">
                    <div id="jobSkillsError" class="error-text"></div>
                </div>

                <div class="form-group">
                    <label for="jobDescInput">Job Description / Info</label>
                    <textarea id="jobDescInput" class="form-textarea" placeholder="Enter job summary and requirements to show customers..."></textarea>
                    <div id="jobDescError" class="error-text"></div>
                </div>

                <button type="submit" id="jobSubmitBtn" class="btn-submit">Post Job Vacancy</button>
            </form>
        </div>

        <div class="job-post-card">
            <h3>Active Job Postings</h3>
            <p class="subtitle">Manage, edit, or delete your posted job vacancies.</p>
            <div id="postedJobsList"></div>
        </div>
    </div>

    <div id="tab-profile" class="tab-content">
        <div class="job-post-card">
            <h3>Recruiter Profile</h3>
            <p class="subtitle">View and update your registered account information. Click Edit under any field to modify and save.</p>
            <div id="profileFieldsContainer"></div>
        </div>
    </div>

</div>


<script>
let candidates = [
    {
        id: 1,
        name: "Tanvir Hossain",
        role: "React / Node.js Lead",
        shortName: "Tanvir",
        score: 94,
        status: "Shortlisted",
        matchedSkills: ["React", "Node.js", "Express", "MongoDB", "Docker"],
        missingSkills: ["AWS"]
    },
    {
        id: 2,
        name: "Nusrat Jahan",
        role: "Full Stack Dev",
        shortName: "Nusrat",
        score: 88,
        status: "Pending",
        matchedSkills: ["React", "JavaScript", "Python", "PostgreSQL"],
        missingSkills: ["Docker", "GraphQL"]
    },
    {
        id: 3,
        name: "Arafat Rahman",
        role: "Frontend Dev",
        shortName: "Arafat",
        score: 76,
        status: "Pending",
        matchedSkills: ["React", "HTML/CSS", "Tailwind"],
        missingSkills: ["Node.js", "Docker"]
    },
    {
        id: 4,
        name: "Sadia Islam",
        role: "Python / Django Dev",
        shortName: "Sadia",
        score: 62,
        status: "Rejected",
        matchedSkills: ["Python", "Django", "SQL"],
        missingSkills: ["React", "Node.js", "Docker"]
    }
];

let jobs = [
    {
        id: 1,
        title: "Senior React / Node.js Lead",
        location: "Dhaka / Remote",
        salary: "$1,200 - $1,800 / mo",
        vacancy: "2",
        experience: "3+ Years",
        jobType: "Full-Time Job",
        deadline: "2026-11-30",
        skills: "React, Node.js, Express, MongoDB, Docker, AWS",
        description: "Looking for an experienced lead full-stack developer with strong React and Node expertise."
    }
];

const PROFILE_STORAGE_KEY = "recruiterRegisteredProfile";
const DEFAULT_PROFILE = {
    fullName: "",
    email: "",
    phone: "",
    designation: "",
    username: "",
    password: ""
};

let editingProfileField = null;

let selectedCandidateId = 1;
let currentFilter = "All";
let editingJobId = null;

document.addEventListener("DOMContentLoaded", () => {
    renderCandidates();
    renderDetailPanel();
    renderChart();
    renderJobsList();
    renderProfileSection();
});

function switchTab(tabName, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

    btn.classList.add('active');
    document.getElementById(`tab-${tabName}`).classList.add('active');

    if (tabName === 'profile') {
        editingProfileField = null;
        renderProfileSection();
    }
}

function showNotification(message) {
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) existingAlert.remove();

    const alertBox = document.createElement('div');
    alertBox.className = 'custom-alert';
    alertBox.innerText = message;
    document.body.appendChild(alertBox);

    setTimeout(() => {
        alertBox.remove();
    }, 3000);
}

function renderCandidates() {
    const listContainer = document.getElementById("candidateList");
    if (!listContainer) return;
    listContainer.innerHTML = "";

    let filtered = candidates.filter(c => {
        if (currentFilter === "All") return true;
        return c.status === currentFilter;
    });

    if (filtered.length === 0) {
        listContainer.innerHTML = `<div style="text-align:center; padding: 15px; color:#64748b; font-size:13px;">No applicants found for "${currentFilter}" filter.</div>`;
        return;
    }

    filtered.forEach(c => {
        const isSelected = c.id === selectedCandidateId;
        const statusClass = c.status === "Shortlisted" ? "status-shortlisted" :
                            c.status === "Rejected" ? "status-rejected" : "status-pending";

        const card = document.createElement("div");
        card.className = `candidate-card ${isSelected ? 'selected' : ''}`;
        card.onclick = () => selectCandidate(c.id);

        card.innerHTML = `
            <div>
                <div class="cand-name">${c.name}</div>
                <div class="cand-role">${c.role}</div>
            </div>
            <div class="cand-meta">
                <span class="score-badge">${c.score}%</span>
                <span class="status-badge ${statusClass}">${c.status}</span>
            </div>
        `;
        listContainer.appendChild(card);
    });
}

function selectCandidate(id) {
    selectedCandidateId = id;
    renderCandidates();
    renderDetailPanel();
}

function renderDetailPanel() {
    const candidate = candidates.find(c => c.id === selectedCandidateId);
    const panel = document.getElementById("detailPanel");
    if (!panel) return;

    if (!candidate) {
        panel.innerHTML = `<div style="text-align:center; color:#64748b; font-size:13px;">Select a candidate to view details</div>`;
        return;
    }

    const matchedHTML = candidate.matchedSkills.map(s => `<span class="tag">${s}</span>`).join("");
    const missingHTML = candidate.missingSkills.map(s => `<span class="tag tag-missing">${s}</span>`).join("");

    panel.innerHTML = `
        <div class="detail-header">
            <div>
                <h3>${candidate.name}</h3>
                <p>${candidate.role} • ${candidate.score}% AI Match Score</p>
            </div>
            <div class="action-btns">
                <button class="btn-action" onclick="updateStatus(${candidate.id}, 'Shortlisted')">Shortlist</button>
                <button class="btn-action" onclick="updateStatus(${candidate.id}, 'Rejected')">Reject</button>
            </div>
        </div>

        <div class="skill-section-title">Matched Skills:</div>
        <div class="tags-container">${matchedHTML}</div>

        <div class="skill-section-title">Missing / Skill Gap:</div>
        <div class="tags-container">${missingHTML}</div>
    `;
}

function updateStatus(id, newStatus) {
    const candidate = candidates.find(c => c.id === id);
    if (candidate) {
        candidate.status = newStatus;
        renderCandidates();
        renderDetailPanel();
    }
}

function filterCandidates(status, buttonEl) {
    currentFilter = status;
    document.querySelectorAll('.filter-pill').forEach(btn => btn.classList.remove('active'));
    buttonEl.classList.add('active');
    renderCandidates();
}

function sortCandidates() {
    const sortVal = document.getElementById("sortSelect").value;
    if (sortVal === "highToLow") {
        candidates.sort((a, b) => b.score - a.score);
    } else if (sortVal === "lowToHigh") {
        candidates.sort((a, b) => a.score - b.score);
    }
    renderCandidates();
    renderChart();
}

function renderChart() {
    const chartBars = document.getElementById("chartBars");
    const xAxis = document.getElementById("xAxis");
    if (!chartBars || !xAxis) return;

    chartBars.innerHTML = `<div class="grid-line" style="bottom: 50%;"></div><div class="grid-line" style="bottom: 100%;"></div>`;
    xAxis.innerHTML = "";

    candidates.forEach(c => {
        const barWrapper = document.createElement("div");
        barWrapper.className = "bar-wrapper";
        barWrapper.innerHTML = `<div class="bar" style="height: ${c.score}%;"></div>`;
        chartBars.appendChild(barWrapper);

        const label = document.createElement("span");
        label.className = "bar-label";
        label.innerText = c.shortName;
        xAxis.appendChild(label);
    });
}

function applyAICriteria(event) {
    event.preventDefault();
    const title = document.getElementById("positionTitle").value;
    const skillsInput = document.getElementById("requiredSkills").value;
    
    if (!skillsInput.trim()) {
        alert("Please enter required skills.");
        return;
    }

    const reqSkills = skillsInput.split(",").map(s => s.trim().toLowerCase());

    candidates.forEach(c => {
        let matched = [];
        let missing = [];

        reqSkills.forEach(req => {
            const allCandSkills = [...c.matchedSkills, ...c.missingSkills].map(s => s.trim());
            const foundSkill = allCandSkills.find(s => s.toLowerCase() === req);

            if (foundSkill) {
                matched.push(foundSkill);
            } else {
                missing.push(req.toUpperCase());
            }
        });

        c.matchedSkills = matched;
        c.missingSkills = missing;
        c.score = Math.round((matched.length / reqSkills.length) * 100);
    });

    sortCandidates();
    showNotification(`AI criteria updated for "${title}"!`);
    switchTab('applicants', document.querySelectorAll('.tab-btn')[0]);
}

function handleJobSubmit(event) {
    event.preventDefault();

    const title = document.getElementById("jobTitleInput").value.trim();
    const location = document.getElementById("jobLocationInput").value.trim();
    const salary = document.getElementById("jobSalaryInput").value.trim();
    const vacancy = document.getElementById("jobVacancyInput").value.trim();
    const experience = document.getElementById("jobExperienceInput").value.trim();
    const jobType = document.getElementById("jobTypeInput").value;
    const deadline = document.getElementById("jobDeadlineInput").value;
    const skills = document.getElementById("jobSkillsInput").value.trim();
    const description = document.getElementById("jobDescInput").value.trim();

    document.querySelectorAll('.error-text').forEach(el => el.innerText = '');

    let isValid = true;

    if (!title) {
        document.getElementById("jobTitleError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!location) {
        document.getElementById("jobLocationError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!salary) {
        document.getElementById("jobSalaryError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!vacancy) {
        document.getElementById("jobVacancyError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!experience) {
        document.getElementById("jobExperienceError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!jobType) {
        document.getElementById("jobTypeError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!deadline) {
        document.getElementById("jobDeadlineError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!skills) {
        document.getElementById("jobSkillsError").innerText = "Please fill the box";
        isValid = false;
    }
    if (!description) {
        document.getElementById("jobDescError").innerText = "Please fill the box";
        isValid = false;
    }

    if (!isValid) {
        showNotification("Please fill the box");
        return;
    }

    const dateObj = new Date(deadline);
    const day = String(dateObj.getDate()).padStart(2, '0');
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const month = months[dateObj.getMonth()];
    const year = dateObj.getFullYear();
    const formattedDeadline = `${day}-${month}-${year}`;

    if (editingJobId !== null) {
        const job = jobs.find(j => j.id === editingJobId);
        if (job) {
            job.title = title;
            job.location = location;
            job.salary = salary;
            job.vacancy = vacancy;
            job.experience = experience;
            job.jobType = jobType;
            job.deadline = deadline;
            job.formattedDeadline = formattedDeadline;
            job.skills = skills;
            job.description = description;
        }
        editingJobId = null;
        document.getElementById("jobSubmitBtn").innerText = "Post Job Vacancy";
    } else {
        const newJob = {
            id: Date.now(),
            title,
            location,
            salary,
            vacancy,
            experience,
            jobType,
            deadline,
            formattedDeadline,
            skills,
            description
        };
        jobs.push(newJob);
    }

    document.getElementById("jobPostForm").reset();
    renderJobsList();
    showNotification("JOB POSTED");
}

function renderJobsList() {
    const listContainer = document.getElementById("postedJobsList");
    if (!listContainer) return;

    if (jobs.length === 0) {
        listContainer.innerHTML = `<p style="color:#64748b; font-size:13px; text-align:center;">No job postings available.</p>`;
        return;
    }

    listContainer.innerHTML = "";
    jobs.forEach(j => {
        let displayDeadline = j.formattedDeadline;
        if (!displayDeadline && j.deadline) {
            const d = new Date(j.deadline);
            const dy = String(d.getDate()).padStart(2, '0');
            const ms = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"][d.getMonth()];
            const yr = d.getFullYear();
            displayDeadline = `${dy}-${ms}-${yr}`;
        }

        const item = document.createElement("div");
        item.className = "job-item-card";
        item.innerHTML = `
            <div class="job-info">
                <h4>${j.title} (${j.vacancy || 1} Vacancy)</h4>
                <p>💼 <strong>Type:</strong> ${j.jobType || 'Full-Time Job'} | 📍 <strong>Location:</strong> ${j.location} | 💰 <strong>Salary:</strong> ${j.salary}</p>
                <p>⏱️ <strong>Exp:</strong> ${j.experience} | 📅 <strong>Deadline:</strong> ${displayDeadline || 'N/A'}</p>
                <p><strong>Required Skills:</strong> ${j.skills}</p>
                <p style="margin-top: 4px; color: #475569;"><strong>Description:</strong> ${j.description}</p>
            </div>
            <div class="job-actions">
                <button class="btn-edit" onclick="editJob(${j.id})">Edit</button>
                <button class="btn-delete" onclick="deleteJob(${j.id})">Delete</button>
            </div>
        `;
        listContainer.appendChild(item);
    });
}

function editJob(id) {
    const job = jobs.find(j => j.id === id);
    if (!job) return;

    document.getElementById("jobTitleInput").value = job.title;
    document.getElementById("jobLocationInput").value = job.location;
    document.getElementById("jobSalaryInput").value = job.salary;
    document.getElementById("jobVacancyInput").value = job.vacancy;
    document.getElementById("jobExperienceInput").value = job.experience;
    document.getElementById("jobTypeInput").value = job.jobType || "Full-Time Job";
    document.getElementById("jobDeadlineInput").value = job.deadline || "";
    document.getElementById("jobSkillsInput").value = job.skills;
    document.getElementById("jobDescInput").value = job.description;

    editingJobId = id;
    document.getElementById("jobSubmitBtn").innerText = "Update Job Post";
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function deleteJob(id) {
    jobs = jobs.filter(j => j.id !== id);
    renderJobsList();
    showNotification("JOB POST DELETED");
}

/* =========================================
   Register Page Validation (Register.html)
   ========================================= */
/* =========================================
   Register ekhon PHP diye validate hoy.
   Register er JS validation uthay deya hoise,
   karon egula form ke atke localStorage e pathaito.
   Dashboard er sob JS (Candidates / Jobs / Profile) ager motoi ache.
   ========================================= */


/* =========================================
   Profile Section Display & Per-Field Edit
   ========================================= */
function getStoredProfile() {
    // FIX: Age DB theke asa SERVER_PROFILE (Register er asol data) use korbo.
    // localStorage khali thakle age "Not provided yet" dekhato - ekhon ar dekhabe na.
    if (window.SERVER_PROFILE) {
        return { ...DEFAULT_PROFILE, ...window.SERVER_PROFILE };
    }
    const raw = localStorage.getItem(PROFILE_STORAGE_KEY);
    if (!raw) return { ...DEFAULT_PROFILE };
    try {
        return { ...DEFAULT_PROFILE, ...JSON.parse(raw) };
    } catch {
        return { ...DEFAULT_PROFILE };
    }
}

function escapeHtml(text) {
    return String(text ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

function renderProfileSection() {
    const container = document.getElementById("profileFieldsContainer");
    if (!container) return;

    const profile = getStoredProfile();
    const fields = [
        { key: "fullName", label: "Full Name", type: "text" },
        { key: "email", label: "Email", type: "email" },
        { key: "phone", label: "Phone", type: "tel" },
        { key: "designation", label: "Designation", type: "text" },
        { key: "username", label: "UserName", type: "text" },
        { key: "password", label: "Password", type: "text" }
    ];

    container.innerHTML = "";

    fields.forEach(field => {
        let value = profile[field.key] || "";
        if (field.key === "password") value = value ? "********" : "";
        const isEditing = editingProfileField === field.key;

        const card = document.createElement("div");
        card.className = "profile-field-card";

        if (isEditing) {
            card.innerHTML = `
                <div class="profile-field-label">${field.label}</div>
                <input type="${field.type}" id="profileEditInput_${field.key}" class="form-input" value="${escapeHtml(value)}">
                <div id="profileEditError_${field.key}" class="error-text"></div>
                <div class="profile-field-actions">
                    <button type="button" class="btn-save-field" onclick="saveProfileField('${field.key}')">Save</button>
                    <button type="button" class="btn-cancel-field" onclick="cancelProfileFieldEdit()">Cancel</button>
                </div>
            `;
        } else {
            card.innerHTML = `
                <div class="profile-field-label">${field.label}</div>
                <div class="profile-field-value">${value ? escapeHtml(value) : '<span style="color:#94a3b8; font-weight:500;">Not provided yet</span>'}</div>
                <div class="profile-field-actions">
                    <button type="button" class="btn-edit" onclick="startProfileFieldEdit('${field.key}')">Edit</button>
                </div>
            `;
        }

        container.appendChild(card);
    });
}

function startProfileFieldEdit(fieldKey) {
    editingProfileField = fieldKey;
    renderProfileSection();
    const inputEl = document.getElementById(`profileEditInput_${fieldKey}`);
    if (inputEl) inputEl.focus();
}

function cancelProfileFieldEdit() {
    editingProfileField = null;
    renderProfileSection();
}

function saveProfileField(fieldKey) {
    const inputEl = document.getElementById(`profileEditInput_${fieldKey}`);
    const errorEl = document.getElementById(`profileEditError_${fieldKey}`);
    if (!inputEl) return;

    const newVal = inputEl.value.trim();
    if (errorEl) errorEl.innerText = "";

    if (!newVal) {
        if (errorEl) errorEl.innerText = "Please fill the box";
        return;
    }

    if (fieldKey === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(newVal)) {
        if (errorEl) errorEl.innerText = "Please enter a valid email address";
        return;
    }

    if (fieldKey === "phone" && !/^[0-9+\-\s]{7,15}$/.test(newVal)) {
        if (errorEl) errorEl.innerText = "Please enter a valid phone number";
        return;
    }

    if (fieldKey === "password" && newVal.length < 6) {
        if (errorEl) errorEl.innerText = "Password must be at least 6 characters";
        return;
    }

    const profile = getStoredProfile();
    profile[fieldKey] = newVal;
    localStorage.setItem(PROFILE_STORAGE_KEY, JSON.stringify(profile));

    editingProfileField = null;
    renderProfileSection();
    showNotification("PROFILE UPDATED");
}
</script>
</body>
</html>