using System.Diagnostics;
using Microsoft.AspNetCore.Mvc;
using _2_creating_ASP.NET_core_MVC_project_using_.NET_CLI.Models;

namespace _2_creating_ASP.NET_core_MVC_project_using_.NET_CLI.Controllers;

public class HomeController : Controller
{
    public IActionResult Index()
    {
        return View();
    }

    public IActionResult Privacy()
    {
        return View();
    }

    [ResponseCache(Duration = 0, Location = ResponseCacheLocation.None, NoStore = true)]
    public IActionResult Error()
    {
        return View(new ErrorViewModel { RequestId = Activity.Current?.Id ?? HttpContext.TraceIdentifier });
    }
}
