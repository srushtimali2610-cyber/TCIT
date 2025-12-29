@extends('layouts.app')
@section('title', 'About Us')

@section('content')

 <style>
        .font{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #384158;
            padding-top: 18px;
            line-height: 30px;
            text-align: justify;
            font-weight: 500;
        }
        .font2{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #384158;
            padding-top: 15px;
            line-height: 25px;
        
            font-size: 14px;
            font-weight: 500;
        
        }
        .bolder{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #384158;
            padding-top: 18px;
            line-height: 30px;
            font-size: 22px;
            font-weight: bolder;
        
            
        }
        .box{
            width: 30%;
            height: 400px;
            float: left;
            margin-right: 30px;
            margin-top: 50px;
            
        }
        .lii{
            height: 40px;
            background-color: white;
            margin-bottom: 10px;
            list-style: none;
            padding-left: 20px;
            border-radius: 5px;
            box-shadow: 2px 2px 2px;
           color: #384158;
           font-size: 20px;
           font-weight: 700;
           
        }
        .boxbig{
            width: 50%;
            height: 380px;
            float: left;
            margin-right: 35px;
            margin-top: 50px;

            
        }
        .container1{
            width: 40%;
            height: 300px;
            border-radius: 2px;
            box-shadow: 1px 1px 1px;
            margin-top: 70px;
            float: right;
            margin-left: 20px;
        }
        body{
            padding: 0px;
            margin: 0px;
        }
        .mail{
            width: 55%;
            height: 30px;
            background-color: rgba(255,255,255,0.4);
            padding-left: 20px;
            margin: top 20px;;
            border: none;
            outline: none;
            cursor: pointer;
        }
         ._button{
            width: 30%;
            height: 30px;
            background: #FFFFFF;
            border: none;
            outline: none;
            font-size: 14px;
            color: #14bdee;
            font-weight: 500;
            letter-spacing: 0.1em;
            margin-top: 50px;
            cursor: pointer;
            padding-left: 0px;
        }
        .wrap{
            width: 90%;
            margin: auto;
        }
        .small{
            color: white;
            font-size: 16px;
            font-weight: 500;
            padding-bottom: 10px;
            
        } 
        .small2{
            color: #76777a ;
            font-size: 16px;
            font-weight: 500;
            padding-bottom: 10px;
            
        } 
        .small3{
            padding-top: 10px;
        }
        .li2{
            float: left;
            list-style: none;
            width: 12%;
            padding-top: 10px;
            color: white;
            margin-right: 10px;
            
        }
        .li3{
            float: left;
            padding-right: 20px;
            list-style: none;
            font-weight: 500;
            font-size: 20px;
          
            color: #384158;

             
        }
        
        
         .act{
            color: #14BDEE;
            text-decoration: underline;
        }

        
       
    </style>

    <div style="width: 90%; margin: auto;">
        
            <div style="text-align: center;font-size: 36px;font-family: 'Times New Roman', Times, serif; color: #384158; margin-top: 60px;font-weight: bolder;">
                 <b> Welcome To TCIT</b>
            </div>
            <div class="font">
                Talent Computer journey started in the year 2015. In this long time span, we have gained a tremendous experience in the field of programming and engineering. We are a team of qualified trainers with a vast experience in fields like Web Development, Web designing, Accounting Training etc. TCIT is specialized in computer-related training. The organization goes out of the way to groom the trainees into industry ready professional by enriching their knowledge in specific domains as well as with full module of soft skill training
            </div>
            <div>
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/our-story.jpg" alt="" width="100%" height="59%">
                    <div class="bolder">Our Stories</div>
                    <div class="font2">TCIT offers Administrative & Software Development courses based on today's hottest technologies, including PHP, Python, JAVA, .NET, Wordpress, Magento, Tally, D.T.P and many more Technologies related..
                    </div>
                </div>
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/mission.jpg" alt="" width="100%" height="59%" >
                    <div class="bolder">Our Mission</div>
                    <div class="font2">To nurture talent in vibrant minds and to provide conducive environment for faculty and students and turn them in to dynamic & result oriented professionals of global stature.
                    </div>
                    
                </div>
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/vision.jpg" alt="" width="100%" height="59%" >
                    <div class="bolder">Our Vision</div>
                    <div class="font2">To be widely recognized as one of the best and most innovative center of relevant and high quality Information Technology and Business programs.
                    </div>
                </div>
            </div>
        
    </div>
    <div style="clear: both;"></div>
    <div style="width: 100%; margin-top: 100px;">
        <div style="background-image: url(https://talentcomputeracademy.in/images/courses_background.jpg); height: 500px;width: 100%;">
            <div style="width: 90%;margin: auto;">
                <div style="text-align: center;font-size: 36px;font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; color: #384158; padding-top: 60px;font-weight:900;">
                    <b> Why Choose Us</b>
               </div>
               <div class="boxbig">
                    <ul>
                        <li class="lii">ISO 9001-2015 Certified Institute.</li>
                        <li class="lii">You're learning from the best.</li>
                        <li class="lii">Affordable Price</li>
                        <li class="lii">Access to high-speed Wi-Fi.</li>
                        <li class="lii">Practical Learning Environment.</li>
                        <li class="lii">Post Training Support</li>
                        <li class="lii">Experience Faculty</li>

                    </ul>
               </div>
               <div class="container1">
                <img src="	https://talentcomputeracademy.in/images/tcit_2.jpg" alt="" width="100%" height="300px">
               </div>

            </div>
        </div>
    </div>
    <div style="clear: both;"></div>
    <div style="width: 100%;">
        <div style=" background-color:#2DC4EF; color: aliceblue; margin-top:100px;">
            <div style=" text-align: left;padding-left: 65px;float: left;width: 47%;">
                    <div style=" font-family:'Times New Roman', Times, serif;font-size: 20px;padding-top: 30px; font-weight: 700;">
                        SIGN UP FOR NEWS AND OFFERS
                    </div>
                    <div style="padding-top: 10px;font-weight: 300px;padding-bottom: 20px;">
                        Subcribe to lastest smartphones news & great deals we offer
                    </div>
            </div>
                <div style="width: 47%; float: left;">
                <input type="email" class="mail" placeholder="Your Email">
                <button type="subscribe" class="_button">SUBSCRIBE</button>
                </div>
                <div style="clear: both;"></div>
        </div>
        
    </div> 
    <div style="width: 100%;height: 500px;background-color: #1E2434;background-image: url(https://talentcomputeracademy.in/images/footer_background.png);background-position: center;">
        <div class="wrap" style="">
            <div style="width: 40%;float: left;">
                <p style="font-size: 35px; color: white;"><b>TC</b><b style="color: #14bdee;">IT</b></p>
                <div class="small">Talent Computer provides training in different language</div>
                <div class="small">like C, C++, Python, Php, React, Angular, Web design,</div>
                <div class="small">DBMS & other Technologies. Talent Computer Training</div>
                <div class="small">institute offers students an innovative way to learn</div>
                <div class="small">Technology.</div>
            </div>
            <div style="width: 35%;float: left;">
                <div style="padding-top: 20px;color: white;padding-bottom: 10px;padding-top: 50px;font-size: 20px;"><b> Contact Us</b></div>
                <div class="small2" style="padding-top: 20PX;">Email: tcit.ahmedabad@gmail.com</div>
                <div class="small2 small3"  >phone:<b style="color: #14bdee;"> +(91) 9904 365 650 , +(91) 9265 283 173</b></div>
                <div class="small2 small3"><b>Branch -1:</b> Raj Ratan Complex, Rajendra Park Char</div>
                <div class="small2">Rasta,Nr. Kaka Bhaji Pav, Odhav, Ahmedabad -</div>
                <div class="small2">382415</div>
                <div class="small2 small3">Branch -2: H/F 11 Sahaj Residency, Above Shreeji</div>
                <div class="small2">Batteries, Takshashila School Rd, Char Rasta,</div>
                <div class="small2">Vastral, Ahmedabad, Gujarat 382418</div>
            </div>
            <div style="width: 10%;float: left;">
                <div style="padding-top: 20px;color: white;padding-bottom: 10px;padding-top: 50px;font-size: 20px;"><b> Pages</b></div>
                <div class="small2 small3" style="padding-top: 20PX;">Home</div>
                <div class="small2 small3" style="padding-top: 20PX;">About</div>
            </div>
            <div style="width: 10%;float: left;">
                <div style="padding-top: 20px;color: white;padding-bottom: 10px;padding-top: 50px;font-size: 20px;"><b style="color: #1E2434;"> Pages</b></div>
                <div class="small2 small3" style="padding-top: 20PX;">Contact</div>
                <div class="small2 small3" style="padding-top: 20PX;">Courses</div>
            </div>
            <div style="clear: both;"></div>
            <hr style="color:#1E2434;margin-top: 30px;">
            <div class="small2 small3">Copyright ©2025 All rights reserved --  <b style="color: white; cursor: pointer;"> Srushti Websoft Solutions</b> </div>
            
        </div>
    </div>

@endsection
