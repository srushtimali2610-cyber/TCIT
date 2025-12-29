@extends('layouts.app')
@section('title', 'Courses')

@section('content')
<style>
        .box{
            width: 100%;
            height: 500px;
            margin-top: 40px;
            box-shadow: 0px 1px 10px rgba(29, 34, 47, 0.1);
            border-radius: 6px;
            
        }
         
        .font{
            padding-left: 20px;
             color: #384158;
            font-size: 20px;
        }
        .small1{
            color: #76777a;
            padding-left: 20px;
            font-size: 16px;
             font-weight: 500;
             padding-bottom: 10px;
            
        } 
        .expert{
            font-size: 15px;
            font-weight: 400;
            color: #384158;
            margin-top: 6px;
            padding-left: 20px;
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

    <div style="width: 90%;margin: auto;">
            <div>
                <div style="text-align: center;font-size: 36px;font-family: 'Times New Roman', Times, serif; color: #384158; margin-top: 60px;font-weight: bolder;">
                  <u> <b> Courses</b></u>
                </div>
            </div>
            <div style="width: 48%;float: left;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/php-mysql-red.jpeg" alt="" width="100%">
                    <p><b class="font" >PHP + MYSQL + CMS</b></p>
                    <div class="small1">You will learn how to work with PHP objects, constants, includes, sessions,</div>
                    <div class="small1">and other features. Also how to create MySQL databases and tables,</div>
                    <div class="small1">establish connection with your php files and many more...</div>
                </div>
            </div>
            <div style="width: 48%;float: right;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/web-designing.jpg" alt="" width="100%">
                    <p><b class="font" >Web Designing</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">The term "web design" is normally used to describe the design process</div>
                    <div class="small1">relating to the front-end (client side) design of a website including writing</div>
                    <div class="small1">markup.</div>
                </div>
            </div>
            <div style="width: 48%;float: left;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/Java-logo-png.png" alt="" width="100%">
                    <p><b class="font" >Core Java / Advance Java</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">It is a Java programming platform. It includes Java programming APIs such</div>
                    <div class="small1">as java.lang, java.io, java.net, java.util, java.sql, java.math etc. It includes core</div>
                    <div class="small1">topics like OOPs, String, Exception, Inner classes, Multithreading, I/O Stream,</div>
                    <div class="small1">Networking, AWT, Swing, etc.</div>
                </div>
            </div>
            <div style="width: 48%;float: right;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/python.jpg" alt="" width="100%">
                    <p><b class="font" >Python Programming</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">Python is a general-purpose programming language. It is an interpreted high-</div>
                    <div class="small1">level general-purpose programming language. Python's design philosophy</div>
                    <div class="small1">emphasizes code readability with its notable use of significant indentation.</div>
                </div>
            </div>
            <div style="width: 48%;float: left;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/Graphic-Designing.jpg" alt="" width="100%">
                    <p><b class="font" >Graphic Designing</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">Graphic design has, as a field of application, different areas of knowledge</div>
                    <div class="small1">focused on any visual communication system.</div>
                
                </div>
            </div>
            <div style="width: 48%;float: right;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/c-c++.png" alt="" width="100%">
                    <p><b class="font" >C and C++</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">C, it is used when a low-level programming language is necessary. While C++</div>
                    <div class="small1">is used for graphics-heavy software as games, photo...</div>
                </div>
            </div>
            <div style="width: 48%;float: left;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/computer-basic.jpg" alt="" width="100%">
                    <p><b class="font" >MS-Office</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">Computer Basic - If you're new to computers or just want to update your</div>
                    <div class="small1">skills, you've come to the right place.</div>
                </div>
            </div>
            <div style="width: 48%;float: right;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/tally-training.jpg" alt="" width="100%">
                    <p><b class="font" >Tally ERP</b></p>
                    <p class="expert">Expert</p>
                    <div class="small11">Tally is basically a computer software which is widely used for accounting</div>
                    <div class="small1">purposes by small and large scale Industries...</div>
                </div>
            </div>
            <div style="width: 48%;float: left;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/dtp.png" alt="" width="100%">
                    <p><b class="font" >DTP</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">Desktop publishing (DTP) is the creation of documents using page layout</div>
                    <div class="small1">software on a personal ("desktop") computer. ...</div>
                </div>
            </div>
            <div style="width: 48%;float: right;">
                <div class="box">
                    <img src="https://talentcomputeracademy.in/images/ccc.jpg" alt="" width="100%">
                    <p><b class="font" >CCC (Course Computer Concept)</b></p>
                    <p class="expert">Expert</p>
                    <div class="small1">CCC Course Full Form is Course on Computer Concepts, which is a</div>
                    <div class="small1">certification program that offers a chance to the average person to acquire</div>
                    <div class="small1">information about information technology. It is an innovative course</div>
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