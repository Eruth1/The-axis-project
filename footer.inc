<footer>
  <div class="wrap">
    <p>COS10011/COS60004/COS60007 CWA</p>
    <p>&#169; Swinburne University of Technology</p>
    <p>Applied Web Project - Part 2</p>
    <p><a href="https://axis-project.atlassian.net/jira/software/projects/AXIS/boards/1" target="_blank" rel="noopener">Jira project board</a></p>
    <p><a href="https://github.com/Eruth1/The-axis-project" target="_blank" rel="noopener">https://github.com/Eruth1/The-axis-project</a></p>
    <p><a href="mailto:thanhntfsc0262@fpt.edu.vn">thanhntfsc0262@fpt.edu.vn</a></p>
    <p class="acknowledgement">We acknowledge the Traditional Custodians of the lands on which Swinburne University of Technology operates, the Wurundjeri Woi-wurrung people of the Kulin Nation, and pay our respects to Elders past and present. <a href="jobs.php#inclusion">Read our commitment to Aboriginal and Torres Strait Islander peoples</a>.</p>
    <p lang="en">GenAI acknowledgement: Quang Hung Phat Tran used Claude to check the code for errors. Fixing mistakes in about.php file</p>
    <p lang="vi">Ghi nhận sử dụng GenAI: Nguyen The Son Pham đã dùng Claude (Anthropic) để hỗ trợ viết và kiểm tra bảng eoi, apply.php và process_eoi.php check error code, kiểm tra validate phía server và tạo dữ liệu test.</p>
    <p lang="vi">GenAI Usage Acknowledgement: Nguyen Huynh Nhat AN used AI model Claude by Anthropic to help write some segments of the Easter Egg and resolve bugs and unwanted details.</p>
  </div>
</footer>

<script>
  const secretCode = [
    'ArrowUp', 'ArrowUp',
    'ArrowDown', 'ArrowDown',
    'ArrowLeft', 'ArrowRight',
    'ArrowLeft', 'ArrowRight',
    'a', 'b', 'Enter'
  ];

  let currentIndex = 0;

  document.addEventListener('keydown', (event) => {
    if (['INPUT', 'TEXTAREA'].includes(event.target.tagName)) return;

    const keyPressed = event.key.length === 1 ? event.key.toLowerCase() : event.key;
    if (keyPressed === secretCode[currentIndex]) {
      currentIndex++;
      if (currentIndex === secretCode.length) {
       currentIndex = 0;
       window.location.href = 'secret-vault.php?play=1';
    }
    } else {
      currentIndex = (keyPressed === secretCode[0]) ? 1 : 0;
    }
  });
</script>

</body>
</html>
