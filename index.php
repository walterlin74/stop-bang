<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STOP-Bang 問卷</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="upper-container container">
        <img src="img/drsnorehome.png" alt="止鼾專家" class="header-image">
    </div>
    <div class="container">
        <h1>STOP-Bang 問卷更新版</h1>
        <div class="subtitle">阻塞型睡眠呼吸中止症風險評估</div>

        <form id="questionnaireForm" action="submit.php" method="POST">
            <div class="personal-info">
                <h2 class="section-title">基本資料</h2>

                <div class="info-row">
                    <div class="info-field">
                        <label for="name">姓名 <span class="optional-text">(選填)</span></label>
                        <input type="text" id="name" name="name">
                    </div>
                    <div class="info-field">
                        <label for="phone">聯絡電話 <span class="optional-text">(選填)</span></label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-field">
                        <label for="height">身高 (公分)</label>
                        <input type="number" id="height" name="height" step="0.1" required>
                    </div>
                    <div class="info-field">
                        <label for="weight">體重 (公斤)</label>
                        <input type="number" id="weight" name="weight" step="0.1" required>
                    </div>
                    <div class="info-field">
                        <label for="bmi">BMI</label>
                        <input type="text" id="bmi" name="bmi" readonly>
                    </div>
                </div>

                <div class="consent-section">
                    <label class="consent-label">
                        <input type="checkbox" id="consent" name="consent" value="1">
                        <span>是否允許將測驗結果和姓名聯絡方式留給診所,方便後續追蹤</span>
                    </label>
                    <p class="consent-note" style="margin-top: 10px; font-size: 13px; color: #7f8c8d;">
                        ※ 若勾選此項,姓名與聯絡電話為必填欄位,並將資料儲存供後續追蹤<br>
                        ※ 若不勾選,您的資料將不會被儲存,僅顯示評估結果
                    </p>
                </div>
            </div>

            <h2 class="section-title">問卷評估</h2>

            <div class="question">
                <div class="question-title">1. 打呼?</div>
                <div class="question-text">你是否打呼大聲(聲音大到可以從關閉的門外聽到,或枕邊人會因你晚上打呼而用手肘頂你)?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q1" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">2. 疲勞?</div>
                <div class="question-text">你是否在白天經常覺得疲勞、疲累或想睡覺(例如開車時睡著)?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q2" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">3. 觀察到?</div>
                <div class="question-text">是否有任何人觀察到你在睡覺時呼吸停止或嗆到/喘氣?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q3" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">4. 血壓?</div>
                <div class="question-text">你是否有高血壓,或正在接受高血壓治療?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q4" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">5. 身高體重指數 (BMI)</div>
                <div class="question-text">身高體重指數是否超過 35 公斤/平方公尺?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q5" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">6. 年紀</div>
                <div class="question-text">年紀超過 50 歲?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q6" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">7. 頸圍尺寸</div>
                <div class="question-text">頸圍尺寸是大號?(從喉結部位測量一圈)<br>
                針對男性,你的襯衫領口是否為 17 吋/43 公分或更大號的?<br>
                針對女性,你的襯衫領口是否為 16 吋/41 公分或更大號的?<br>
                <span class="note">* 捲尺請向櫃檯索取</span></div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q7" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">8. 性別</div>
                <div class="question-text">性別 – 男性?</div>
                <div class="options">
                    <label class="radio-label">
                        <input type="radio" name="q8" value="1" required>
                        <span>是</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="0">
                        <span>否</span>
                    </label>
                </div>
            </div>

            <!-- 隱藏欄位用於傳送計算結果 -->
            <input type="hidden" id="total_score" name="total_score">
            <input type="hidden" id="risk_level" name="risk_level">

            <button type="submit" class="submit-btn">計算風險評估結果</button>
        </form>

        <div id="result" class="result"></div>

        <div class="warning">
            <strong>重要提醒:</strong>此問卷僅供初步風險評估參考,不能取代專業醫療診斷。如有疑慮,請諮詢專業醫療人員。
        </div>
    </div>
    <div class="container" style="padding: 0;">
        <img src="img/footer.jpg" alt="Footer" class="footer-image">
    </div>

    <script>
        // Auto-calculate BMI
        const heightInput = document.getElementById('height');
        const weightInput = document.getElementById('weight');
        const bmiInput = document.getElementById('bmi');

        function calculateBMI() {
            const height = parseFloat(heightInput.value);
            const weight = parseFloat(weightInput.value);

            if (height > 0 && weight > 0) {
                const heightInMeters = height / 100;
                const bmi = weight / (heightInMeters * heightInMeters);
                bmiInput.value = bmi.toFixed(1);
            } else {
                bmiInput.value = '';
            }
        }

        heightInput.addEventListener('input', calculateBMI);
        weightInput.addEventListener('input', calculateBMI);

        // 動態控制姓名和電話的必填狀態
        const consentCheckbox = document.getElementById('consent');
        const nameInput = document.getElementById('name');
        const phoneInput = document.getElementById('phone');
        const nameLabel = document.querySelector('label[for="name"]');
        const phoneLabel = document.querySelector('label[for="phone"]');

        function updateRequiredFields() {
            if (consentCheckbox.checked) {
                // 勾選同意追蹤 - 姓名和電話變為必填
                nameInput.required = true;
                phoneInput.required = true;
                nameLabel.innerHTML = '姓名 <span style="color: #e74c3c;">*</span>';
                phoneLabel.innerHTML = '聯絡電話 <span style="color: #e74c3c;">*</span>';
            } else {
                // 未勾選 - 姓名和電話為選填
                nameInput.required = false;
                phoneInput.required = false;
                nameLabel.innerHTML = '姓名 <span class="optional-text">(選填)</span>';
                phoneLabel.innerHTML = '聯絡電話 <span class="optional-text">(選填)</span>';
            }
        }

        consentCheckbox.addEventListener('change', updateRequiredFields);

        // 初始化狀態
        updateRequiredFields();

        document.getElementById('questionnaireForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const q1 = parseInt(document.querySelector('input[name="q1"]:checked').value);
            const q2 = parseInt(document.querySelector('input[name="q2"]:checked').value);
            const q3 = parseInt(document.querySelector('input[name="q3"]:checked').value);
            const q4 = parseInt(document.querySelector('input[name="q4"]:checked').value);
            const q5 = parseInt(document.querySelector('input[name="q5"]:checked').value);
            const q6 = parseInt(document.querySelector('input[name="q6"]:checked').value);
            const q7 = parseInt(document.querySelector('input[name="q7"]:checked').value);
            const q8 = parseInt(document.querySelector('input[name="q8"]:checked').value);

            const totalScore = q1 + q2 + q3 + q4 + q5 + q6 + q7 + q8;
            const firstFourScore = q1 + q2 + q3 + q4;

            const isMale = q8 === 1;
            const highBMI = q5 === 1;
            const largeNeck = q7 === 1;

            let riskLevel = '';
            let riskClass = '';
            let riskDescription = '';

            // 判斷高度風險
            const isHighRisk = totalScore >= 5 ||
                              (firstFourScore >= 2 && isMale) ||
                              (firstFourScore >= 2 && highBMI) ||
                              (firstFourScore >= 2 && largeNeck);

            if (isHighRisk) {
                riskLevel = '高度風險';
                riskClass = 'high';
                riskDescription = `您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>高度風險</strong>。<br><br>
                    <strong>總分:${totalScore} 分</strong><br>
                    建議您盡快諮詢睡眠專科醫師或耳鼻喉科醫師,進行進一步的睡眠檢查與評估。`;
            } else if (totalScore >= 3) {
                riskLevel = '中度風險';
                riskClass = 'medium';
                riskDescription = `您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>中度風險</strong>。<br><br>
                    <strong>總分:${totalScore} 分</strong><br>
                    建議您諮詢醫療專業人員,評估是否需要進行睡眠檢查。`;
            } else {
                riskLevel = '低度風險';
                riskClass = 'low';
                riskDescription = `您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>低度風險</strong>。<br><br>
                    <strong>總分:${totalScore} 分</strong><br>
                    目前風險較低,但若有持續的睡眠問題,仍建議諮詢醫療專業人員。`;
            }

            // 設定隱藏欄位值
            document.getElementById('total_score').value = totalScore;
            document.getElementById('risk_level').value = riskLevel;

            // 檢查是否同意追蹤
            const isConsent = consentCheckbox.checked;

            if (isConsent) {
                // 同意追蹤 - 直接提交表單到後端,在 submit.php 顯示結果
                this.submit();
            } else {
                // 未同意追蹤 - 在此頁顯示結果,不提交到後端
                const resultDiv = document.getElementById('result');
                resultDiv.className = 'result ' + riskClass;
                resultDiv.innerHTML = `
                    <div class="result-title">${riskLevel}</div>
                    <div class="result-text">${riskDescription}</div>
                `;
                resultDiv.style.display = 'block';

                resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                // 顯示提示訊息
                setTimeout(() => {
                    const notice = document.createElement('div');
                    notice.className = 'alert alert-info';
                    notice.style.marginTop = '20px';
                    notice.innerHTML = '<strong>提示:</strong> 您的問卷結果已顯示完成。由於未同意追蹤,您的資料不會被儲存。';
                    resultDiv.parentNode.insertBefore(notice, resultDiv.nextSibling);
                }, 1000);
            }
        });
    </script>
</body>
</html>
