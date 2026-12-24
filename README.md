# 巧妙的绕过

<img src="assets/site-logo.svg" alt="巧妙的绕过标志" width="112" height="112">

## 题目描述

好汉哥设置了一个坚固的屏障，没有人能绕过它来获取flag。 听说PHP是世界上最好的语言，它的一些特性非常“好用”。 来证明你自己吧！

## flag

aicx{not_easy_bypass_success}

## 备注

此题为**2025届AI创新社网安队内部选拔赛**

## Docker 与 CI/CD

在项目根目录构建并启动：

```sh
docker build -f docker/Dockerfile -t clever-bypass:local .
docker run --rm -p 127.0.0.1:30000:80 -e 'GZCTF_FLAG=flag{local_test}' clever-bypass:local
```

访问 <http://localhost:30000/>。

向 `main` 推送时，GitHub Actions 发布 `ghcr.io/<owner>/<repo>:latest`，GitLab CI 发布 `$CI_REGISTRY_IMAGE:latest`。
GitHub 使用内置 `GITHUB_TOKEN`，需允许 Actions 写入对应的 GHCR 包；GitLab 需启用 Container Registry，并配置支持 TLS DinD 的特权 Docker Runner（共享 `/certs/client`）。
