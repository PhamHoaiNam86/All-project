using System;
using System.Collections.Generic;
using System.Linq;
using System.Web;
using System.Web.Mvc;

namespace FashionShop.Controllers
{
    public class ContactController : Controller
    {
        // GET: Contact
        public ActionResult Index()
        {
            return View();
        }

        [HttpPost]
        public ActionResult SendMessage(string name, string email, string message)
        {
            // TODO: Implement email sending logic
            ViewBag.Message = "Thank you for your message! We will get back to you soon.";
            return View("Index");
        }
    }
}

