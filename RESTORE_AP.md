# Notes from restoration of AP....


## Infrastructure
EC2 instance - t3.medium (2 VCPU, 4GB RAM)
artpractical.smittyweygant.com

Key pair - aws_ssh_2025_12_28.pem


ssh -i ~/.ssh/aws_ssh_2025_12_28.pem ec2-user@artpractical.smittyweygant.com

CCA Folder
https://drive.google.com/drive/folders/1aeJSh9zJuQ8VVKjqmx8FFcLxNJuUzW34

Files
https://drive.google.com/file/d/1o3iuNo16oe_sDdWrocDx7xLu99qpN_YG/


# Install PHP5.6

Add PHP PPA to the APT package repository sources.

console

Copy
sudo add-apt-repository ppa:ondrej/php

sudo apt update

sudo apt install php5.6 php5.6-cli php5.6-common -y

php -v



# Configure database for phpmyadmin

