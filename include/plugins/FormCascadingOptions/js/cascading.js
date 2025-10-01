document.addEventListener("DOMContentLoaded", function () {
    const level1 = document.getElementById("level1");
    const level2 = document.getElementById("level2");
    const level3 = document.getElementById("level3");

    const data = {
        hardware: {
            laptop: ["Battery Issue", "Screen Issue", "Keyboard Issue"],
            desktop: ["Power Supply", "Hard Disk", "Motherboard"]
        },
        software: {
            windows: ["Installation", "Update", "Crash"],
            linux: ["Kernel Issue", "Driver Issue", "Package Issue"]
        }
    };

    level1.addEventListener("change", function () {
        level2.innerHTML = "<option value=''>-- Select Subcategory --</option>";
        level3.innerHTML = "<option value=''>-- Select Detail --</option>";
        if (this.value && data[this.value]) {
            Object.keys(data[this.value]).forEach(sub => {
                let opt = document.createElement("option");
                opt.value = sub;
                opt.textContent = sub.charAt(0).toUpperCase() + sub.slice(1);
                level2.appendChild(opt);
            });
        }
    });

    level2.addEventListener("change", function () {
        level3.innerHTML = "<option value=''>-- Select Detail --</option>";
        const cat = level1.value;
        if (cat && this.value && data[cat][this.value]) {
            data[cat][this.value].forEach(detail => {
                let opt = document.createElement("option");
                opt.value = detail.toLowerCase().replace(/\s+/g, "_");
                opt.textContent = detail;
                level3.appendChild(opt);
            });
        }
    });
});
