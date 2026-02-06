namespace QLChiTieu.Forms
{
    partial class LoginForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblTitle;
        private Label lblUsername;
        private Label lblPassword;
        private TextBox txtUsername;
        private TextBox txtPassword;
        private Button btnLogin;
        private Button btnRegister;

        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        private void InitializeComponent()
        {
            this.lblTitle = new Label();
            this.lblUsername = new Label();
            this.lblPassword = new Label();
            this.txtUsername = new TextBox();
            this.txtPassword = new TextBox();
            this.btnLogin = new Button();
            this.btnRegister = new Button();
            this.SuspendLayout();
            
            // lblTitle
            this.lblTitle.AutoSize = true;
            this.lblTitle.Font = new Font("Microsoft Sans Serif", 16F, FontStyle.Bold);
            this.lblTitle.Location = new Point(120, 30);
            this.lblTitle.Name = "lblTitle";
            this.lblTitle.Size = new Size(200, 26);
            this.lblTitle.Text = "ĐĂNG NHẬP";
            this.lblTitle.TextAlign = ContentAlignment.MiddleCenter;
            
            // lblUsername
            this.lblUsername.AutoSize = true;
            this.lblUsername.Location = new Point(50, 90);
            this.lblUsername.Name = "lblUsername";
            this.lblUsername.Size = new Size(100, 15);
            this.lblUsername.Text = "Tên đăng nhập:";
            
            // lblPassword
            this.lblPassword.AutoSize = true;
            this.lblPassword.Location = new Point(50, 130);
            this.lblPassword.Name = "lblPassword";
            this.lblPassword.Size = new Size(70, 15);
            this.lblPassword.Text = "Mật khẩu:";
            
            // txtUsername
            this.txtUsername.Location = new Point(150, 87);
            this.txtUsername.Name = "txtUsername";
            this.txtUsername.Size = new Size(200, 23);
            this.txtUsername.TabIndex = 0;
            
            // txtPassword
            this.txtPassword.Location = new Point(150, 127);
            this.txtPassword.Name = "txtPassword";
            this.txtPassword.Size = new Size(200, 23);
            this.txtPassword.TabIndex = 1;
            
            // btnLogin
            this.btnLogin.Location = new Point(150, 170);
            this.btnLogin.Name = "btnLogin";
            this.btnLogin.Size = new Size(90, 35);
            this.btnLogin.TabIndex = 2;
            this.btnLogin.Text = "Đăng nhập";
            this.btnLogin.UseVisualStyleBackColor = true;
            this.btnLogin.Click += new EventHandler(this.btnLogin_Click);
            
            // btnRegister
            this.btnRegister.Location = new Point(260, 170);
            this.btnRegister.Name = "btnRegister";
            this.btnRegister.Size = new Size(90, 35);
            this.btnRegister.TabIndex = 3;
            this.btnRegister.Text = "Đăng ký";
            this.btnRegister.UseVisualStyleBackColor = true;
            this.btnRegister.Click += new EventHandler(this.btnRegister_Click);
            
            // LoginForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(450, 250);
            this.Controls.Add(this.lblTitle);
            this.Controls.Add(this.lblUsername);
            this.Controls.Add(this.lblPassword);
            this.Controls.Add(this.txtUsername);
            this.Controls.Add(this.txtPassword);
            this.Controls.Add(this.btnLogin);
            this.Controls.Add(this.btnRegister);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.MinimizeBox = false;
            this.Name = "LoginForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Đăng nhập - Quản lý Chi tiêu";
            this.Load += new EventHandler(this.LoginForm_Load);
            this.ResumeLayout(false);
            this.PerformLayout();
        }
    }
}




