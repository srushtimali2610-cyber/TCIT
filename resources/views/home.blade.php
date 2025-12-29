@extends('layouts.app')
@section('title', 'Home')

@section('content')
<!-- Hero Section -->

<style>
     .bb{
            height: 500px;
            width: 100%;
        
        }
        .b2{
            height: 250px;
            width: 100%;
            
        }
        .b3{
            width: 20%;
            height: 150px;
            
            float: left;
            margin-top: 20px;
            margin-bottom: 20px;
            margin-left: 50px;
            padding-top: 30px;
            text-align: center;
           
        }
        .b4{
            width: 100%;
            height: 1100px;
            
            margin-top: 50px;
        }
        .b5{
            width: 28%;
            height: 400px;
            float: left;
            
            margin-left: 45px;
            margin-top: 50px;
            margin-right: 5px;
            box-shadow: 5px 5px 10px rgba(29, 34, 47, 0.1);
            border-radius: 8px;
            background-color: white;
            
        }
        .b6{
            width: 40%;
            height: 400px;
            margin-left: 60px;
            float: left;
            margin-right: 40px;
            
        
        }
        .b8{
            width: 30%;
            height: 400px;
            margin-left: 14%;
            float: left;
            background-color: white;
            

        }
       
       
        .letter{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #384158;
            padding-top: 18px;
            line-height: 30px;
            text-align: center;
            font-weight: 500;
            width: 700px;
            margin: auto;

        }
        .fontbolder{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #384158;
            padding-top: 18px;
            line-height: 30px;
            font-size: 22px;
            font-weight: bolder;
            text-align: center;
        
            
        }
        .font{
            padding-left: 30px;
             color: #384158;
            font-size: 20px;
            font-weight: 900;
            padding-top: 20px;
        }
        .font2{
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #76777a;
            padding-top: 15px;
            line-height: 25px;
            padding-left: 25px;
            font-size: 16px;
            font-weight: 500;
            padding-right: 20px;
        
        }
        .expert{
            font-size: 18px;
            font-weight: 500;
            color: #384158;
            margin-top: 6px;
            padding-left: 30px;
        }
        ._button2{
            width: 20%;
            height: 40px;
            background:#14BDEE;
            border: none;
            outline: none;
            font-size: 14px;
            color: white;
            font-weight: 500;
            letter-spacing: 0.1em;
            margin-top: 50px;
            cursor: pointer;
            padding-left: 0px;
            text-align: center;
        }
        .submit{
            width: 82%;
            height: 40px;
            background:#14BDEE;
            border: none;
            outline: none;
            font-size: 14px;
            color: white;
            font-weight: 500;
            letter-spacing: 0.1em;
            cursor: pointer;
            padding-left: 20px;
            text-align: center;
            margin-left: 35px;
            margin-top: 10px;
        }
        .box {
            width: 80%;
            height: 40px;
            margin-top: 20px;
            border: solid 1px #d9d9d9;
            margin-left: 35px;
        }
        .textarea {
            width: 80%;
            height: 70px;
           margin-top: 15px;
           border:solid 1px #d9d9d9;
           margin-left:35px;
           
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
 
    <div>
        <div class="bb" style="margin-top: 50px;">
            <img src="	https://talentcomputeracademy.in/images/quality-website-design.jpg" alt="" width="100%" height="500px">
        </div>
        <div >
            <div class="b2">
                <div style="text-align: center;font-size: 36px;font-family: 'Times New Roman', Times, serif; color: #384158; margin-top: 200px;font-weight: bolder;">
                    <b> Welcome To TCIT</b>
               </div>
               <div class="letter">
                Talent Computer Institute of Technology is a fast growing Information Technology company that has spread its wings in the areas of Software Development, Corporate Training & Staffing to cater to the needs of varied set of clients. The company is managed by a group of professionals who have wide expertise in various areas of business.
               </div>
            </div>
            <div class="b2">
                <div class="b3" style="text-center"> 
                    <img src="https://talentcomputeracademy.in/images/icon_1.png" style="margin:auto" alt="">
                    <div class="fontbolder">The Experts</div>
                </div>
                <div class="b3" style="text-center">
                    <img src="https://talentcomputeracademy.in/images/icon_2.png" style="margin:auto" alt="" >
                    <div class="fontbolder">Best Value for Money

                    </div>
                </div>
                <div class="b3" style="text-center">
                    <img src="https://talentcomputeracademy.in/images/icon_3.png" style="margin:auto" alt="">
                    <div class="fontbolder">Best Courses</div>
                </div>
                <div class="b3" style="text-center">
                    <img src="https://talentcomputeracademy.in/images/icon_4.png" style="margin:auto" alt="">
                    <div class="fontbolder">Award & Reward</div>
                </div>
            </div>
            <div class="b4"  style="background-image: url(https://talentcomputeracademy.in/images/courses_background.jpg); height: 1200px;width: 100%;">
                <div style="text-align: center;font-size: 36px;font-family: 'Times New Roman', Times, serif; color: #384158; margin-top: 30px;font-weight:900;font-size: 42px; padding-top: 50px;">
                    <b> Popular Courses</b>
               </div>
            <div>
                <div class="b5">
                        <img src="https://talentcomputeracademy.in/images/computer-basic.jpg" alt="" width="100%">
                        <div class="font">Computer Basic</div>
                        <div class="expert">Expert</div>
                        <div class="font2">Computer Basic - If you're new to computers or just want to update your skills, you've come to the right place.</div>
                </div>
                <div class="b5">
                        <img src="https://talentcomputeracademy.in/images/ccc.jpg" alt="" width="100%">
                        <div class="font">CCC (Course Computer Concept)</div>
                        <div class="expert">Expert</div>
                        <div class="font2">CCC Course (Course on Computer Concepts) As full form suggest it's one type of Computer basic course with Gujarati, Hindi typing.</div>
                </div>
                <div class="b5">
                        <img src="https://talentcomputeracademy.in/images/tally-course-TCIT.jpg" alt="" width="100%">
                        <div class="font">Tally</div>
                        <div class="expert">Expert</div>
                        <div class="font2">Tally is basically a computer software which is widely used for accounting purposes by small and large scale It is an accounting software...</div>
                </div>
                <div class="b5">
                    <img src="https://talentcomputeracademy.in/images/c-c++.png" alt="" width="100%">
                    <div class="font">C and C++</div>
                    <div class="expert">Expert</div>
                    <div class="font2">C, it is used when a low-level programming language is necessary. While C++ is used for graphics-heavy software such as games,photo...</div>
            </div>
            <div class="b5">
                    <img src="https://talentcomputeracademy.in/images/web-designing.jpg" alt="" width="100%">
                    <div class="font">Web Design</div>
                    <div class="expert">Expert</div>
                    <div class="font2">The term "web design" is normally used to describe the design process relating to the front-end (client side) design of a website including writing markup.</div>
            </div>
            <div class="b5">
                    <img src="https://talentcomputeracademy.in/images/php-mysql-red.jpeg" alt="" width="100%">
                    <div class="font">PHP + MYSQL + CMS</div>
                    <div class="expert">Expert</div>
                    <div class="font2">With PHP, you can connect to and manipulate databases. MySQL is the most popular database system used with PHP.</div>
            </div>
            <div>
                <button type="subscribe" class="_button2" style="margin-left: 40%;">VIEW ALL COURSES</button>
            </div>
            </div>



            </div>
        </div>
    </div>
    <div style="clear: both;"></div>
    <div style="background-color: #384158;width: 100%;height:400px;">
        <div >
            <div class="b6" >
                <div style="text-align: center;font-size: 40px;font-family:Georgia, 'Times New Roman', Times, serif; color: white; margin-top: 100px;font-weight: bolder;">
                    <b> Register Now</b>
               </div>
               <div style="color: #FFFFFF;font-size: 16px; padding-left: 23%;padding-top: 20px;" >
                Fill the Detail & Submit.
                </div>
                <div style="color: #14BDEE;padding-left: 23%;font-size: 50px; padding-top: 30px;font-family:'Times New Roman', Times, serif; font-weight: 700;">
                    7      <b style="color: #76777a;font-size: 80px;"> /  </b>         3000+
                </div>
                <div style="padding-left: 20%;color: white;">YEARS ______         TOTAL STUDENTS</div>
                
            </div>
             <div class="b8">
                <div style="color: #384158;text-align: center;padding-top: 20px;font-size: 24px;font-weight: 700;"> <b>COURSES  NOW</b>
                </div>
                <div ><input class="box" placeholder="Your Name:"></div>
                <div> <input class="box" placeholder="phone:"></div>
                <div > <select name="" id="" style="width: 82%; height: 40px;border: 1px solid  #d9d9d9;margin-left: 35px;margin-top: 20px;">
                        <option value="">Choose Subject</option>
                        <option value="">C Langauge</option>
                        <option value="">C++</option>
                        <option value="">Java</option>
                        <option value="">Python</option>
                        <option value="">.net</option>
                        <option value="">PHP + MYSQL + CMS</option>
                        <option value="">web Designing</option>
                        <option value="">Web Developement</option>
                        <option value="">Computer basic</option>
                        <option value="">CCC</option>
                        <option value="">Tally</option>
                        <option value="">D.T.P</option>
                       
                    </select>
                </div>
                <div><textarea class="textarea" style="color: #76777a;padding-top: 20px; ">Message:</textarea>
                </div>
                <div >
                    <button type="subscribe" class="submit">Submit Now</button>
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
