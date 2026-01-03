function changeView() {
    var signUpBox = document.getElementById("signUpBox");
    var signInBox = document.getElementById("signInBox");

    signInBox.classList.toggle("d-none");
    signUpBox.classList.toggle("d-none");

}

function signUp() {
    var f = document.getElementById("fname");
    var l = document.getElementById("lname");
    var e = document.getElementById("email");
    var p = document.getElementById("password");
    var m = document.getElementById("mobile");
    var g = document.getElementById("gender");

    var form = new FormData();
    form.append("f", f.value);
    form.append("l", l.value);
    form.append("e", e.value);
    form.append("p", p.value);
    form.append("m", m.value);
    form.append("g", g.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var text = r.responseText;

            if (text == "success") {
                f.value = "";
                l.value = "";
                e.value = "";
                p.value = "";
                m.value = "";

                document.getElementById("msg").innerHTML = "";
                changeView();
            } else {
                document.getElementById("msg").innerHTML = text;
            }

        }
    }

    r.open("POST", "signUpProcess.php", true);
    r.send(form);
}

function signIn() {
    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberme = documen.getElementById("rememberMe");

    var form = new FormData();
    form.append("e", email.value);
    form.append("p", password.value);
    form.append("rm", rememberme.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "success") {
                window.location = "home.php";

            } else {
                document.getElementById("msg2").innerHTML = t;
            }
        }
    }

    r.open("POST", "signInProcess.php", true);
    r.send();

}

function forgotPassword() {
    var email = document.getElementById("email2");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = responseText;

        }
    }
    r.open("GET", "forgetPasswordProcess.php?e=" + email.value, true);
    r.send();

}

function signout() {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "home.php";
            }
        }

    }

    r.open("GET", "signoutprocess.php", true);
    r.send();
}

function viewpw() {
    var pwtxt = Document.getElementById("pwtxt");
    var pwbtn = document.getElementById("viewpassword");

    if (pwtxt.type == "text") {

        pwtxt.type = "password";
        pwbtn.innerHTML = "<i class='bi bi-eye-fill'></i>";

    } else {
        pwbtn.innerHTML = "<i class='bi bi-eye-slash-fill'></i>";


    }



}

function changeImage() {

    var view = document.getElementById("viewimg");
    var file = document.getElementById("profileimg");

    file.onchange = function() {

        var file1 = this.files[0];
        var url1 = window.URL.createObjectURL(file1);
        view.src = url1;
    }


}

function update_profile() {

    var fname = document.getElementById("fn");
    var lname = document.getElementById("ln");
    var mobile = document.getElementById("mo");
    var line1 = document.getElementById("l1");
    var line2 = document.getElementById("l2");
    var province = document.getElementById("pr");
    var district = document.getElementById("dr");
    var city = document.getElementById("ci");
    var postal_code = document.getElementById("pc");
    var image = document.getElementById("profileimg");

    var form = new FormData();
    form.append("fn", fname.value);
    form.append("ln", lname.value);
    form.append("mo", mobile.value);
    form.append("li1", line1.value);
    form.append("li2", line2.value);
    form.append("pr", province.value);
    form.append("di", district.value);
    form.append("ci", city.value);
    form.append("pc", postal_code.value);
    form.append("image", image.files[0]);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var r = r.responseText;
            alert(t);

        }
    }

    r.open("POST", "updateProfileProcess.php", true);
    r.send(form);










}

function changeProductImage() {


    var image = document.getElementById("imageuploader");




    image.onchange = function() {

        var img_count = image.files.lenght;

        for (var x = 0; x < img_count; x++) {

            var file = this.files[0];
            var url = window.URL.createObjectURL(file);

            document.getElementById("preview" + x).src = url;

        }




    }
}

function changeStatus(id) {

    var product_id = id;
    var switch_btn = document.getElementById("flexSwitchCheckDefault" + id);
    var switch_lbl = document.getElementById("switchlbl" + id);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText
            alert(t);
        }
    }

    r.open("GET", "statusChangeProcess.php?id=" + product_id, true);
    r.send();
}

function sortFunction() {

    var search =
}

function clearSort() {
    window.location = "myproducts.php";
}

function sendId(id) {

    var r = new XMLHttpRequest()

    r.onreadystatechange = function() {

        if (r.readyState == 4) {
            var t = r.responseText;


        } else {

            alert(t);

        }
    }

    r.open("GET", "sendProductIdProcess.php?id=" + id, true);
    r.send();
}

function updateProduct() {

    var title = document.getElementById("ti");
    var qty = document.getElementById("qty");
    var delivery_within_colombo = document.getElementById("dwc");
    var delivery_outof_colombo = document.getElementById("doc");
    var description = document.getElementById("desc");
    var image = document.getElementById("imageuploader");

    var f = new FormData();
    f.append("", title.value);
    f.append("", qty.value);
    f.append("", delivery_within_colombo.value);
    f.append("", delivery_outof_colombo.value);
    f.append("", description.value);
    f.append("", image.files[0]);


    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        id(r.readyState == 4) {
            var t = r.responseText();
            alert(t);

        }
    }

}

function advancedSearch(x) {

    var search_txt = document.getElementById("s1");
    var category = document.getElementById("c1");
    var brand = document.getElementById("b1");
    var model = document.getElementById("m1");
    var condition = document.getElementById("con");
    var color = document.getElementById("col");
    var price_from_txt = document.getElementById("pf");
    var price_to_txt = document.getElementById("pt");
    var sort = document.getElementById("sort");

    var form = new FormData();
    form.append("page", x);
    form.append("s", search_txt.value);
    form.append("c", category.value);
    form.append("b", brand.value);
    form.append("m", model.value);
    form.append("c1", condition.value);
    form.append("c2", color.value);
    form.append("p1", price_from_txt.value);
    form.append("p2", price_to_txt.value);
    form.append("s1", sort.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById();
        }
    }

    r.open("POST", "advancedSearchprocess.php", true);
    r.send(form);

}

function printInvoice() {
    var page = document.getElementById("page").innerHTML;
    var restorePage = document.body.innerHTML;
    document.body.innerHTML = page;
    window.print();
    document.body.innerHTML = restorePage;
}

var xm;

function adminVerification() {

    var e = document.getElementById("em");

    var form = new FormData();
    form.append("em", e.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText();
            if (t == "success") {
                var verificationModal = document.getElementById("varificationModal");
                xm = new bootstrap.Modal(verificationModal);
                xm.show();

            }
        }
    }


    r.open("POST", "adminVerficationProcess.php", true);
    r.send(form);



}

function verify() {

    var vcode = document.getElementById("vcode");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("GET", "verifyProcess.php?id-" + vcode.value, true);
    r.send();
}


function viewMessages(email) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("GET", "viewMessageProcess.php?email=");
}

function sendMsg() {

    var reciver_mail = document.getElementById("rmail");
    var msg_txt = document.getElementById("msgTxt");


    var f = new FormData();
    f.append("rm", reciver_mail.innerHTML);
    f.append("mt", msg_txt.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "message.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "sendMsgProcess.php", true);
    r.send();
}