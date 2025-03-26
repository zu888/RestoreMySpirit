<?php $this->disableAutoLayout();?>

<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        FAQs
    </title>
    <?= $this->Html->meta(
        'favicon.ico',
        '/webroot/assets/favicon.ico',
        ['type' => 'icon']
    ) ?>
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <style>
        body {
            background-color: #1D809F;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        body::after {
            content: "";
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: -1;
            opacity: 0.5;
            filter: brightness(50%);
        }

        .top-nav {
            background-color: rgba(255, 255, 255);
        }


         .question {
             background-color: #f7f7f7;
             border: 1px solid #ddd;
             border-radius: 4px;
             padding: 10px;
             cursor: pointer;
         }

        .answer {
            display: none;
            padding: 10px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
        }

    </style>
</head>
<body id="page-top">
<nav class="top-nav" style="border-radius: 10px; width: calc(1080px);">
    <div class="top-nav-title">
        <a href="<?= $this->Url->build('/') ?>"><span>RestoreMySpirit</span></a>
    </div>
    <div style="text-align: right;">
        <a href="<?= $this->Url->build('/') ?>" style="background-color: #1D809F; color: white; border-radius: 5px; padding: 8px 16px; text-decoration: none;">Home</a>
    </div>
</nav>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>


        <div class="row">
            <div class="column-responsive column-80">
                <div class="customers view content">
                    <h3>FAQs</h3>



                    <div class="question" onclick="toggleAnswer('answer1')">
                        <h4 class="question-heading" >Isn't this a scam?</h4>
                        <div id="answer1" class="answer">No, RestoreMySpirit is not a scam. Steve, the owner of RestoreMySpirit, is a qualified spiritual healer who has been practicing for over 10 years. He has helped many clients through his services and has received positive feedback from them. Spiritual healing is a legitimate alternative therapy that has been used for centuries in many cultures and has been shown to have benefits for mental, emotional, and physical well-being.</div>
                    </div>

                    <div class="question" onclick="toggleAnswer('answer2')">
                        <h4 class="question-heading" >What services does RestoreMySpirit offer?</h4>
                        <div id="answer2" class="answer">RestoreMySpirit offers a range of spiritual healing services to help clients with their mental, emotional, and physical health. These services include energy healing, chakra balancing, meditation, and more. Steve will work with each client to create a personalized treatment plan based on their individual needs and goals. He also offers remote healing sessions, allowing clients to receive the benefits of spiritual healing from the comfort of their own home or any other location they choose.</div>
                    </div>

                    <div class="question" onclick="toggleAnswer('answer3')">
                        <h4 class="question-heading" >How can spiritual healing benefit me?</h4>
                        <div id="answer3" class="answer">Spiritual healing can benefit you in many ways, including reducing stress and anxiety, improving your mood, increasing your energy levels, and enhancing your overall sense of well-being. It can also help to alleviate physical symptoms such as pain and improve your immune system. Many clients report feeling more grounded, centered, and connected to their inner selves after receiving spiritual healing.</div>
                    </div>


                    <div class="question" onclick="toggleAnswer('answer4')">
                        <h4 id="question4" class="question-heading">What qualifications does Steve, the owner of RestoreMySpirit, have?</h4>
                        <div class="answer" id="answer4">
                            <p>Steve is a qualified spiritual healer with certifications in energy healing and chakra balancing. He has also completed advanced training in various spiritual healing modalities and has been practicing for over 10 years. In addition, he continues to participate in ongoing education and training to stay up-to-date with the latest research and techniques in the field of spiritual healing.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer5')">
                        <h4 id="question5" class="question-heading">Can I receive spiritual healing remotely or do I need to be in person?</h4>
                        <div class="answer" id="answer5">
                            <p>Yes, you can receive spiritual healing remotely. Steve offers remote healing sessions via phone or video call. This allows you to receive the benefits of spiritual healing from the comfort of your own home or any other location you choose. Remote sessions are just as effective as in-person sessions, as energy is not limited by physical space.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer6')">
                        <h4 id="question6" class="question-heading">Is spiritual healing a religious practice?</h4>
                        <div class="answer" id="answer6">
                            <p>No, spiritual healing is not a religious practice. While it may incorporate aspects of various spiritual traditions, it is not affiliated with any particular religion or belief system. Spiritual healing is a holistic approach to healing that focuses on the mind, body, and spirit, and aims to restore balance and harmony to all aspects of the self.</p>
                        </div>
                    </div>

                    <div class="question" onclick="toggleAnswer('answer7')">
                        <h4 id="question7" class="question-heading">How long does a typical spiritual healing session last?</h4>
                        <div class="answer" id="answer7">
                            <p>A typical spiritual healing session with Steve lasts around one hour. This allows enough time for you to relax, experience the healing techniques used, and fully benefit from the session. However, the length of the session may vary depending on your individual needs and preferences.</p>
                        </div>
                    </div>

                    <div class="question" onclick="toggleAnswer('answer8')">
                        <h4 id="question8" class="question-heading">What should I expect during a spiritual healing session?</h4>
                        <div class="answer" id="answer8">
                            <p>During a spiritual healing session, you can expect to lie down or sit comfortably while Steve uses various techniques to help balance your energy and promote relaxation. These techniques may include energy healing, chakra balancing, guided meditation, or other methods depending on your specific needs. Steve will work with you to create a customized healing plan that addresses your unique concerns and goals.</p>
                        </div>
                    </div>

                    <div class="question" onclick="toggleAnswer('answer9')">
                        <h4 id="question9" class="question-heading">Will I feel any physical sensations during a spiritual healing session?</h4>
                        <div class="answer" id="answer9">
                            <p>It is common to feel a sense of warmth or tingling during a spiritual healing session, but every person's experience is unique. Some people may experience emotions or memories coming to the surface, while others may simply feel relaxed and peaceful. Whatever your experience may be, it is important to trust the healing process and allow your body to fully relax and receive the benefits of the session.</p>
                        </div>
                    </div>


                    <div class="question" onclick="toggleAnswer('answer10')">
                        <h4 id="question10" class="question-heading">Is spiritual healing safe?</h4>
                        <div class="answer" id="answer10">
                            <p>Yes, spiritual healing is generally safe for most people. However, if you have any concerns, you should speak to your healthcare provider before receiving any type of alternative therapy.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer11')">
                        <h4 id="question11" class="question-heading">How many sessions do I need to receive the full benefits of spiritual healing?</h4>
                        <div class="answer" id="answer11">
                            <p>The number of sessions required to receive the full benefits of spiritual healing can vary depending on the individual and their specific needs. Steve will work with you to create a personalized treatment plan based on your goals.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer12')">
                        <h4 id="question12" class="question-heading">Can spiritual healing help with mental health issues such as anxiety or depression?</h4>
                        <div class="answer" id="answer12">
                            <p>Yes, spiritual healing can be a helpful complement to traditional therapies for mental health issues. However, it should not be used as a substitute for professional medical advice or treatment.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer13')">
                        <h4 id="question13" class="question-heading">How much does a spiritual healing session cost?</h4>
                        <div class="answer" id="answer13">
                            <p>The cost of a spiritual healing session with Steve varies depending on the service and duration of the session. Please contact RestoreMySpirit for more information on pricing.</p>
                        </div>
                    </div>
                    <div class="question" onclick="toggleAnswer('answer14')">
                        <h4 id="question14" class="question-heading">Is there any scientific evidence to support the effectiveness of spiritual healing?</h4>
                        <div class="answer" id="answer14">
                            <p>While there is limited scientific evidence to support the effectiveness of spiritual healing, many people report positive benefits from this type of therapy. It is important to note that spiritual healing should not be used as a substitute for professional medical advice or treatment.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div id="scroll-to-top-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 99;">
            <button id="scroll-to-top-btn" style="display: none; background-color: #333; color: white; padding: 10px 20px; border: none; border-radius: 50%; font-size: 16px; cursor: pointer; position: relative;">
                <i class="fas fa-chevron-up" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></i>
            </button>
        </div>

        <style>
            #scroll-to-top-container:hover #scroll-to-top-btn {
                display: block;
            }
        </style>

        <?php echo '
    <script>
        function toggleAnswer(id) {
            var x = document.getElementById(id);
            if (x.style.display === "none" || x.style.display === "") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }
    </script>';
        ?>



        <?php echo '<script>
    var scrollToTopBtn = document.getElementById("scroll-to-top-btn");
    window.onscroll = function() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            scrollToTopBtn.style.display = "block";
        } else {
            scrollToTopBtn.style.display = "none";
        }
    };
    scrollToTopBtn.addEventListener("click", function() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    });
</script>'; ?>

    </div>

</main>
<!-- your HTML code here -->




<footer>
</footer>
</body>
</html>
