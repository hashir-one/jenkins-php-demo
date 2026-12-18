pipeline {
    agent any

    environment {
        EC2_HOST = '13.126.184.65	'
        EC2_USER = 'ec2-user'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }
        stage('Verify PHP File') {
            steps {
                bat 'dir index.php'
            }
        }
        stage('Deploy to AWS EC2') {
            steps {
                withCredentials([file(credentialsId: 'ec2-pem-key', variable: 'SSH_KEY')]) {
                    bat '''
                        scp -i "%SSH_KEY%" -o StrictHostKeyChecking=no "%WORKSPACE%\\index.php" %EC2_USER%@%EC2_HOST%:/var/www/html/
                    '''
                }
            }
        }
    }
}
