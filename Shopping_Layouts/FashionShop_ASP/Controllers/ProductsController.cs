using System;
using System.Collections.Generic;
using System.Linq;
using System.Web;
using System.Web.Mvc;

namespace FashionShop.Controllers
{
    public class ProductsController : Controller
    {
        // GET: Products
        public ActionResult Index()
        {
            return View();
        }

        public ActionResult Detail(int id = 0)
        {
            ViewBag.ProductId = id;
            return View();
        }

        public ActionResult Category(string category = "")
        {
            ViewBag.Category = category;
            return View("Index");
        }
    }
}

