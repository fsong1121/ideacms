<?php
// +----------------------------------------------------------------------
// | 专注于产品，坚持小而美，赋能开发者，助力企业发展！
// +----------------------------------------------------------------------
// | Copyright (c) 2009~2049 https://www.ideacms.net All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | 程序开源并非等于免费,商业使用务必购买正版授权,以免引起不必要的法律纠纷.
// +----------------------------------------------------------------------
namespace app\common\logic\admin;

use app\common\logic\BaseLogic;
use think\facade\Db;

class Base extends BaseLogic
{
    /**
     * 根据uuid判断是否具有访问当前页面的权限
     * @param string $uuid
     * @param string $controller 当前控制器
     * @param string $action 当前方法
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function checkRoleAuth(string $uuid = '', string $controller = '', string $action = '') : array
    {
        $allController = Db::name('admin_menu')
            ->where('controller', '<>', '')
            ->where('is_show', 1)
            ->column('controller');
        foreach ($allController as $key => $value) {
            $controllerArr = explode('/',$value);
            if(count($controllerArr) > 1) {
                $allController[$key] = $controllerArr[1];
            }
        }
        $roleId = Db::name('admin')
            ->where('uuid', $uuid)
            ->value('role_id');
        if ($roleId > 0 && in_array($controller, $allController)) {
            $roleList = [];
            $rolePower = Db::name('admin_role')
                ->where('id', $roleId)
                ->value('power');
            $roleMenu = Db::name('admin_menu')
                ->where('id', 'in', $rolePower)
                ->select()
                ->toArray();
            foreach ($roleMenu as $value) {
                $menuController = $value['controller'];
                if($value['is_addon'] == 1) {
                    $menuController = explode('/',$value['controller'])[1];
                }
                $roleStr = $menuController;
                if (empty($value['operation'])) {
                    $roleStr = $roleStr . '/index';
                } else {
                    $roleStr = $roleStr . '/' . $value['operation'];
                }
                //其他允许方法
                if (!empty($value['other_operation'])) {
                    $operationArr = explode(',', $value['other_operation']);
                    foreach ($operationArr as $k => $v) {
                        array_push($roleList, $menuController . '/' . $v);
                    }
                }
                array_push($roleList, $roleStr);
            }
            if (!in_array($controller . '/' . $action, $roleList)) {
                return fail();
            }
        }
        return success();
    }

    /**
     * 安全写入 config 目录下的 PHP 配置文件
     * 使用 var_export 生成数组，避免请求参数被当作 PHP 代码执行
     * @param string $name 配置文件名（不含 .php）
     * @param array $data 配置数据
     * @throws \RuntimeException
     */
    protected function writeConfigFile(string $name, array $data) : void
    {
        $file = rtrim(config_path(), '/\\') . DIRECTORY_SEPARATOR . $name . '.php';
        $code = "<?php\n// 由后台设置生成，请勿手工修改\nreturn " . var_export($data, true) . ";\n";
        $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (file_put_contents($tmp, $code, LOCK_EX) === false) {
            throw new \RuntimeException('配置文件写入失败');
        }
        if (!@rename($tmp, $file)) {
            @unlink($file);
            if (!@rename($tmp, $file)) {
                @unlink($tmp);
                throw new \RuntimeException('配置文件写入失败');
            }
        }
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($file, true);
        }
    }

    /**
     * 单行字符串（去除空字节和换行）
     * @param mixed $value
     * @param string $default
     * @return string
     */
    protected function cfgStr($value, string $default = '') : string
    {
        if (is_array($value) || is_object($value)) {
            return $default;
        }
        return str_replace(["\0", "\r", "\n"], '', (string)$value);
    }

    /**
     * 多行文本（保留换行，如支付证书、协议内容），仅去除空字节
     * @param mixed $value
     * @param string $default
     * @return string
     */
    protected function cfgText($value, string $default = '') : string
    {
        if (is_array($value) || is_object($value)) {
            return $default;
        }
        return str_replace("\0", '', (string)$value);
    }

    /**
     * 仅保留可用于标识/目录名的字符
     * @param mixed $value
     * @param string $default
     * @return string
     */
    protected function cfgKey($value, string $default = '') : string
    {
        $value = preg_replace('/[^A-Za-z0-9_\-.]/', '', $this->cfgStr($value));
        $value = str_replace('..', '', (string)$value);
        return $value === '' ? $default : $value;
    }

    /**
     * 整数并限定范围
     * @param mixed $value
     * @param int $default
     * @param int $min
     * @param int $max
     * @return int
     */
    protected function cfgInt($value, int $default = 0, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX) : int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            $value = $default;
        }
        return max($min, min($max, (int)$value));
    }

    /**
     * 数字字符串（保留小数），非法值回退默认值
     * @param mixed $value
     * @param string $default
     * @return string
     */
    protected function cfgNum($value, string $default = '0') : string
    {
        $value = trim($this->cfgStr($value));
        if ($value === '' || !is_numeric($value)) {
            return $default;
        }
        return $value;
    }

    /**
     * URL 校验，非法值回退默认值
     * @param mixed $value
     * @param string $default
     * @return string
     */
    protected function cfgUrl($value, string $default = '') : string
    {
        $value = $this->cfgStr($value);
        return filter_var($value, FILTER_VALIDATE_URL) ? $value : $default;
    }
}