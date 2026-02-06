namespace QLChiTieu.Forms
{
    partial class RegisterForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblTitle;
        private Label lblUsername;
        private Label lblPassword;
        private Label lblConfirmPassword;
        private Label lblFullName;
        private Label lblEmail;
        private TextBox txtUsername;
        private TextBox txtPassword;
        private TextBox txtConfirmPassword;
        private TextBox txtFullName;
        private TextBox txtEmail;
        private Button btnRegister;
        private Button btnCancel;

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
            this.lblConfirmPassword = new Label();
            this.lblFullName = new Label();
            this.lblEmail = new Label();
            this.txtUsername = new TextBox();
            this.txtPassword = new TextBox();
            this.txtConfirmPassword = new TextBox();
            this.txtFullName = new TextBox();
            this.txtEmail = new TextBox();
            this.btnRegister = new Button();
            this.btnCancel = new Button();
            this.SuspendLayout();
            
            // lblTitle
            this.lblTitle.AutoSize = true;
            this.lblTitle.Font = new Font("Microsoft Sans Serif", 16F, FontStyle.Bold);
            this.lblTitle.Location = new Point(120, 20);
            this.lblTitle.Name = "lblTitle";
            this.lblTitle.Size = new Size(200, 26);
            this.lblTitle.Text = "ĐĂNG KÝ";
            this.lblTitle.TextAlign = ContentAlignment.MiddleCenter;
            
            // lblUsername
            this.lblUsername.AutoSize = true;
            this.lblUsername.Location = new Point(30, 70);
            this.lblUsername.Name = "lblUsername";
            this.lblUsername.Size = new Size(100, 15);
            this.lblUsername.Text = "Tên đăng nhập:";
            
            // lblPassword
            this.lblPassword.AutoSize = true;
            this.lblPassword.Location = new Point(30, 110);
            this.lblPassword.Name = "lblPassword";
            this.lblPassword.Size = new Size(70, 15);
            this.lblPassword.Text = "Mật khẩu:";
            
            // lblConfirmPassword
            this.lblConfirmPassword.AutoSize = true;
            this.lblConfirmPassword.Location = new Point(30, 150);
            this.lblConfirmPassword.Name = "lblConfirmPassword";
            this.lblConfirmPassword.Size = new Size(120, 15);
            this.lblConfirmPassword.Text = "Xác nhận mật khẩu:";
            
            // lblFullName
            this.lblFullName.AutoSize = true;
            this.lblFullName.Location = new Point(30, 190);
            this.lblFullName.Name = "lblFullName";
            this.lblFullName.Size = new Size(60, 15);
            this.lblFullName.Text = "Họ tên:";
            
            // lblEmail
            this.lblEmail.AutoSize = true;
            this.lblEmail.Location = new Point(30, 230);
            this.lblEmail.Name = "lblEmail";
            this.lblEmail.Size = new Size(40, 15);
            this.lblEmail.Text = "Email:";
            
            // txtUsername
            this.txtUsername.Location = new Point(160, 67);
            this.txtUsername.Name = "txtUsername";
            this.txtUsername.Size = new Size(200, 23);
            this.txtUsername.TabIndex = 0;
            
            // txtPassword
            this.txtPassword.Location = new Point(160, 107);
            this.txtPassword.Name = "txtPassword";
            this.txtPassword.Size = new Size(200, 23);
            this.txtPassword.TabIndex = 1;
            
            // txtConfirmPassword
            this.txtConfirmPassword.Location = new Point(160, 147);
            this.txtConfirmPassword.Name = "txtConfirmPassword";
            this.txtConfirmPassword.Size = new Size(200, 23);
            this.txtConfirmPassword.TabIndex = 2;
            
            // txtFullName
            this.txtFullName.Location = new Point(160, 187);
            this.txtFullName.Name = "txtFullName";
            this.txtFullName.Size = new Size(200, 23);
            this.txtFullName.TabIndex = 3;
            
            // txtEmail
            this.txtEmail.Location = new Point(160, 227);
            this.txtEmail.Name = "txtEmail";
            this.txtEmail.Size = new Size(200, 23);
            this.txtEmail.TabIndex = 4;
            
            // btnRegister
            this.btnRegister.Location = new Point(160, 270);
            this.btnRegister.Name = "btnRegister";
            this.btnRegister.Size = new Size(90, 35);
            this.btnRegister.TabIndex = 5;
            this.btnRegister.Text = "Đăng ký";
            this.btnRegister.UseVisualStyleBackColor = true;
            this.btnRegister.Click += new EventHandler(this.btnRegister_Click);
            
            // btnCancel
            this.btnCancel.Location = new Point(270, 270);
            this.btnCancel.Name = "btnCancel";
            this.btnCancel.Size = new Size(90, 35);
            this.btnCancel.TabIndex = 6;
            this.btnCancel.Text = "Hủy";
            this.btnCancel.UseVisualStyleBackColor = true;
            this.btnCancel.Click += new EventHandler((s, e) => this.Close());
            
            // RegisterForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(400, 330);
            this.Controls.Add(this.lblTitle);
            this.Controls.Add(this.lblUsername);
            this.Controls.Add(this.lblPassword);
            this.Controls.Add(this.lblConfirmPassword);
            this.Controls.Add(this.lblFullName);
            this.Controls.Add(this.lblEmail);
            this.Controls.Add(this.txtUsername);
            this.Controls.Add(this.txtPassword);
            this.Controls.Add(this.txtConfirmPassword);
            this.Controls.Add(this.txtFullName);
            this.Controls.Add(this.txtEmail);
            this.Controls.Add(this.btnRegister);
            this.Controls.Add(this.btnCancel);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.MinimizeBox = false;
            this.Name = "RegisterForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Đăng ký - Quản lý Chi tiêu";
            this.Load += new EventHandler(this.RegisterForm_Load);
            this.ResumeLayout(false);
            this.PerformLayout();
        }
    }
}




