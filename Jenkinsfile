// Jenkins pipeline for Employee Manager (CSC418 Assignment 3)
// Triggered by a GitHub push webhook. Deploys the app with Docker Compose,
// runs the Selenium test suite in a container (headless Chrome), and emails
// the results to the author of the pushed commit (read from git, not hard-coded).

pipeline {
    agent any

    triggers { githubPush() }

    options {
        timestamps()
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '20'))
    }

    environment {
        TEST_REPO    = 'https://github.com/nimraumar516/employee-app-tests.git'
        TEST_IMAGE   = 'empapp-selenium-tests'
        APP_NETWORK  = 'empapp_net'
        APP_PORT     = '8200'
    }

    stages {
        stage('Checkout Application') {
            steps {
                checkout scm
                script {
                    // Who pushed? Take it from the commit itself.
                    env.COMMIT_EMAIL  = sh(script: "git log -1 --pretty=format:'%ae'", returnStdout: true).trim()
                    env.COMMIT_AUTHOR = sh(script: "git log -1 --pretty=format:'%an'", returnStdout: true).trim()
                    env.COMMIT_MSG    = sh(script: "git log -1 --pretty=format:'%s'",  returnStdout: true).trim()
                    env.COMMIT_SHA    = sh(script: "git rev-parse --short HEAD",       returnStdout: true).trim()
                    echo "Commit ${env.COMMIT_SHA} by ${env.COMMIT_AUTHOR} <${env.COMMIT_EMAIL}>"
                }
            }
        }

        stage('Deploy (Docker Compose)') {
            steps {
                withCredentials([
                    string(credentialsId: 'empapp-db-root-password', variable: 'DB_ROOT_PASSWORD'),
                    string(credentialsId: 'empapp-db-password',      variable: 'DB_PASSWORD')
                ]) {
                    sh 'docker compose up -d --build'
                }
                // Wait until the web app answers
                sh '''
                    for i in $(seq 1 40); do
                      if curl -fs http://localhost:${APP_PORT}/index.php >/dev/null; then
                        echo "Application is up"; exit 0
                      fi
                      sleep 3
                    done
                    echo "Application did not start in time"; docker compose logs; exit 1
                '''
            }
        }

        stage('Checkout Tests') {
            steps {
                dir('selenium-tests') {
                    git branch: 'main', url: "${TEST_REPO}"
                }
            }
        }

        stage('Test (Selenium in Docker)') {
            steps {
                dir('selenium-tests') {
                    sh 'docker build -t ${TEST_IMAGE} .'
                    sh 'mkdir -p reports'
                    // Run on the app's Docker network so the tests reach the "web" container directly
                    sh '''
                        docker run --rm \
                          --network ${APP_NETWORK} \
                          --shm-size=1g \
                          -u $(id -u):$(id -g) \
                          -e BASE_URL=http://web \
                          -v "$PWD/reports:/tests/reports" \
                          ${TEST_IMAGE}
                    '''
                }
            }
        }
    }

    post {
        always {
            archiveArtifacts allowEmptyArchive: true, artifacts: 'selenium-tests/reports/**'
            script {
                def summary = 'No test results were produced.'
                if (fileExists('selenium-tests/reports/results.xml')) {
                    def r = junit testResults: 'selenium-tests/reports/results.xml'
                    summary = "Total: ${r.totalCount}, Passed: ${r.passCount}, Failed: ${r.failCount}, Skipped: ${r.skipCount}"
                }
                if (env.COMMIT_EMAIL) {
                    emailext(
                        to: env.COMMIT_EMAIL,
                        subject: "[Jenkins] ${env.JOB_NAME} #${env.BUILD_NUMBER}: ${currentBuild.currentResult} - Selenium test results",
                        mimeType: 'text/html',
                        attachmentsPattern: 'selenium-tests/reports/report.html',
                        body: """
                            <h2>Selenium Test Results</h2>
                            <p>Hi ${env.COMMIT_AUTHOR},</p>
                            <p>Your push triggered build <b>#${env.BUILD_NUMBER}</b> of <b>${env.JOB_NAME}</b>.</p>
                            <table border="1" cellpadding="6" cellspacing="0">
                              <tr><td>Commit</td><td>${env.COMMIT_SHA} - ${env.COMMIT_MSG}</td></tr>
                              <tr><td>Build status</td><td><b>${currentBuild.currentResult}</b></td></tr>
                              <tr><td>Tests</td><td>${summary}</td></tr>
                            </table>
                            <p>Full HTML report attached. Console: <a href="${env.BUILD_URL}console">${env.BUILD_URL}console</a></p>
                            <p>Test results: <a href="${env.BUILD_URL}testReport">${env.BUILD_URL}testReport</a></p>
                        """
                    )
                }
            }
        }
    }
}
