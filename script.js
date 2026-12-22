function searchTutorials() {

    // Get what the user typed
    let searchInput = document.getElementById("searchInput");

    // Convert the search text to lowercase
    let searchValue = searchInput.value.toLowerCase();

    // Get all course cards
    let courses = document.querySelectorAll(".course-card");

    // Check every course
    courses.forEach(function (course) {

        let courseName = course.querySelector("h3").textContent.toLowerCase();

        // Show matching courses
        if (courseName.includes(searchValue)) {
            course.style.display = "block";
        } else {
            course.style.display = "none";
        }

    });

}