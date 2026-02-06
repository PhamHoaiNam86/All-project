using QLChiTieu.Forms;

namespace QLChiTieu
{
    internal static class Program
    {
        [STAThread]
        static void Main()
        {
            ApplicationConfiguration.Initialize();
            
            LoginForm loginForm = new LoginForm();
            if (loginForm.ShowDialog() == DialogResult.OK && loginForm.CurrentUser != null)
            {
                Application.Run(new MainForm(loginForm.CurrentUser));
            }
        }
    }
}




