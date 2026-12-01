using Microsoft.AspNetCore.Mvc;

public class HomeController : Controller
{
    public IActionResult Index()
    {
        HttpContext.Session.SetString("Name", "Heung-Min Son");
        return View();
    }

    public IActionResult Show()
    {
        ViewBag.Name = HttpContext.Session.GetString("Name");
        return View();
    }
}