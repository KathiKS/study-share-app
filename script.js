async function fetchFiles() {
  const res = await fetch("api/list.php");
  const files = await res.json();

  const subjectFilter = document.getElementById("subjectFilter")?.value.toLowerCase() || "";
  const searchText = document.getElementById("searchBox")?.value.toLowerCase() || "";

  const container = document.getElementById("fileList");
  container.innerHTML = "";

  // Populate subject dropdown
  if (document.getElementById("subjectFilter")) {
    let subjects = new Set(files.map(f => f.subject));
    document.getElementById("subjectFilter").innerHTML =
      `<option value="">All</option>` + Array.from(subjects).map(s => `<option>${s}</option>`).join("");
  }

  files
    .filter(f =>
      (subjectFilter === "" || f.subject.toLowerCase() === subjectFilter) &&
      (searchText === "" || f.description.toLowerCase().includes(searchText))
    )
    .forEach(file => {
      const div = document.createElement("div");
      div.className = "file-card";
      div.innerHTML = `
        <h3>${file.subject} (${file.year} - ${file.department})</h3>
        <p><b>Uploaded by:</b> ${file.uploader}</p>
        <p>${file.description}</p>
        <a href="${file.file_url}" target="_blank">📂 View File</a>

        <div class="comment-box">
          <h4>Comments</h4>
          <div id="comments-${file.id}"></div>
          <input type="text" id="commentInput-${file.id}" placeholder="Add a comment">
          <button onclick="addComment(${file.id})">Post</button>
        </div>
      `;
      container.appendChild(div);
      fetchComments(file.id);
    });
}

// Fetch comments for a file
async function fetchComments(fileId) {
  const res = await fetch("api/comments.php?file_id=" + fileId);
  const comments = await res.json();
  const container = document.getElementById("comments-" + fileId);
  container.innerHTML = comments.map(c => `<div class="comment">${c.comment_text} - <i>${c.username}</i></div>`).join("");
}

// Add a comment to a file
async function addComment(fileId) {
  const input = document.getElementById("commentInput-" + fileId);
  const text = input.value.trim();
  if (!text) return;

  await fetch("api/comments.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ file_id: fileId, comment: text, username: "Anonymous" })
  });
  input.value = "";
  fetchComments(fileId);
}

// Initialize homepage
function initHomePage() {
  if (document.getElementById("fileList")) {
    document.getElementById("subjectFilter").addEventListener("change", fetchFiles);
    document.getElementById("searchBox").addEventListener("input", fetchFiles);
    fetchFiles();
  }
}
