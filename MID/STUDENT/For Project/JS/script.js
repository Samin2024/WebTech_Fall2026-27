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
function handleRegisterSubmit(event) {
    event.preventDefault();

    const fullName = document.getElementById("fullName").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const designation = document.getElementById("designation").value.trim();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    document.querySelectorAll('.error-text').forEach(el => el.innerText = '');

    let isValid = true;

    if (!fullName) {
        document.getElementById("fullNameError").innerText = "Please fill the box";
        isValid = false;
    }

    if (!email) {
        document.getElementById("emailError").innerText = "Please fill the box";
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("emailError").innerText = "Please enter a valid email address";
        isValid = false;
    }

    if (!phone) {
        document.getElementById("phoneError").innerText = "Please fill the box";
        isValid = false;
    } else if (!/^[0-9+\-\s]{7,15}$/.test(phone)) {
        document.getElementById("phoneError").innerText = "Please enter a valid phone number";
        isValid = false;
    }

    if (!designation) {
        document.getElementById("designationError").innerText = "Please fill the box";
        isValid = false;
    }

    if (!username) {
        document.getElementById("usernameError").innerText = "Please fill the box";
        isValid = false;
    }

    if (!password) {
        document.getElementById("passwordError").innerText = "Please fill the box";
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters";
        isValid = false;
    }

    if (!confirmPassword) {
        document.getElementById("confirmPasswordError").innerText = "Please fill the box";
        isValid = false;
    } else if (password !== confirmPassword) {
        document.getElementById("confirmPasswordError").innerText = "Passwords do not match";
        isValid = false;
    }

    if (!isValid) {
        showNotification("Please fix the errors");
        return;
    }

    const profileData = {
        fullName,
        email,
        phone,
        designation,
        username,
        password
    };

    localStorage.setItem(PROFILE_STORAGE_KEY, JSON.stringify(profileData));
    showNotification("REGISTRATION SUCCESSFUL");
    document.getElementById("registerForm").reset();
}

function clearRegisterErrors() {
    document.querySelectorAll('.error-text').forEach(el => el.innerText = '');
}

/* =========================================
   Profile Section Display & Per-Field Edit
   ========================================= */
function getStoredProfile() {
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
        const value = profile[field.key] || "";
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