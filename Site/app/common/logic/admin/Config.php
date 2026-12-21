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

class Config extends Base
{
    /**
     * 允许的上传后缀（与 Upload 控制器中的硬编码白名单保持一致）
     */
    private const ALLOW_EXT = [
        'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'ico', 'psd',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'mp3', 'mp4', 'avi', 'mov', 'zip', 'rar', '7z', 'gz'
    ];

    /**
     * 保存网站设置
     * @param $param
     * @return array
     */
    public function saveSite($param) : array
    {
        try {
            $old = (array)config('site');
            $data = [
                'url' => $this->cfgUrl($param['m_url'] ?? ($old['url'] ?? '')),
                'title' => $this->cfgStr($param['title'] ?? ($old['title'] ?? '')),
                'logo' => $this->cfgStr($param['logo'] ?? ($old['logo'] ?? '')),
                'name' => $this->cfgStr($param['name'] ?? ($old['name'] ?? '')),
                'phone' => $this->cfgStr($param['phone'] ?? ($old['phone'] ?? '')),
                'tel' => $this->cfgStr($param['tel'] ?? ($old['tel'] ?? '')),
                'openid' => $this->cfgStr($param['openid'] ?? ($old['openid'] ?? '')),
                'qq' => $this->cfgStr($param['qq'] ?? ($old['qq'] ?? '')),
                'template' => $this->cfgKey($param['template'] ?? ($old['template'] ?? '')),
                'keywords' => $this->cfgStr($param['keywords'] ?? ($old['keywords'] ?? '')),
                'description' => $this->cfgStr($param['description'] ?? ($old['description'] ?? '')),
                'company' => $this->cfgStr($param['company'] ?? ($old['company'] ?? '')),
                'record' => $this->cfgStr($param['record'] ?? ($old['record'] ?? '')),
                'copyright' => $this->cfgStr($param['copyright'] ?? ($old['copyright'] ?? '')),
                'hot_key' => $this->cfgStr($param['hot_key'] ?? ($old['hot_key'] ?? '')),
                'open_pc' => (string)$this->cfgInt($param['open_pc'] ?? ($old['open_pc'] ?? 0), 0, 0, 1),
                'app_id' => $this->cfgStr($param['app_id'] ?? ($old['app_id'] ?? '')),
                'api_key' => $this->cfgStr($param['api_key'] ?? ($old['api_key'] ?? '')),
                'token_ttl' => (string)$this->cfgInt($param['token_ttl'] ?? ($old['token_ttl'] ?? 10), 10, 1, 86400),
                'refresh_token_ttl' => (string)$this->cfgInt($param['refresh_token_ttl'] ?? ($old['refresh_token_ttl'] ?? 20), 20, 1, 2592000),
                'user_reserved_word' => $this->cfgStr($param['user_reserved_word'] ?? ($old['user_reserved_word'] ?? '')),
                'user_recharge' => (string)$this->cfgInt($param['user_recharge'] ?? ($old['user_recharge'] ?? 0), 0, 0, 1),
                'user_recharge_gift' => $this->cfgNum($param['user_recharge_gift'] ?? ($old['user_recharge_gift'] ?? '0'), '0'),
                'code_login' => (string)$this->cfgInt($param['code_login'] ?? ($old['code_login'] ?? 0), 0, 0, 1),
                'other_login' => (string)$this->cfgInt($param['other_login'] ?? ($old['other_login'] ?? 0), 0, 0, 1),
                'log_days' => (string)$this->cfgInt($param['log_days'] ?? ($old['log_days'] ?? 0), 0, 0, 3650),
                'map_key' => $this->cfgStr($param['map_key'] ?? ($old['map_key'] ?? '')),
            ];
            $this->writeConfigFile('site', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存上传设置
     * @param $param
     * @return array
     */
    public function saveUpload($param) : array
    {
        try {
            $old = (array)config('upload');
            $rawType = strtolower($this->cfgStr($param['uptype'] ?? ($old['uptype'] ?? '')));
            $exts = [];
            foreach (explode(',', $rawType) as $ext) {
                $ext = trim($ext);
                if (preg_match('/^[a-z0-9]{1,8}$/', $ext) && in_array($ext, self::ALLOW_EXT, true)) {
                    $exts[$ext] = true;
                }
            }
            if (empty($exts)) {
                return fail('包含非法后缀');
            }
            $oldLocation = (string)($old['uplocation'] ?? '1');
            $location = (string)($param['uplocation'] ?? $oldLocation);
            if (!in_array($location, ['1', '2', '3', '4'], true)) {
                $location = in_array($oldLocation, ['1', '2', '3', '4'], true) ? $oldLocation : '1';
            }
            $data = [
                'uptype' => implode(',', array_keys($exts)),
                'upsize' => (string)$this->cfgInt($param['upsize'] ?? ($old['upsize'] ?? 20), 20, 1, 1024),
                'uplocation' => $location,
                'qiniu_ak' => $this->cfgStr($param['qiniu_ak'] ?? ($old['qiniu_ak'] ?? '')),
                'qiniu_sk' => $this->cfgStr($param['qiniu_sk'] ?? ($old['qiniu_sk'] ?? '')),
                'qiniu_bucket' => $this->cfgStr($param['qiniu_bucket'] ?? ($old['qiniu_bucket'] ?? '')),
                'qiniu_domain' => $this->cfgStr($param['qiniu_domain'] ?? ($old['qiniu_domain'] ?? '')),
                'qcloud_appId' => $this->cfgStr($param['qcloud_appId'] ?? ($old['qcloud_appId'] ?? '')),
                'qcloud_secretId' => $this->cfgStr($param['qcloud_secretId'] ?? ($old['qcloud_secretId'] ?? '')),
                'qcloud_secretKey' => $this->cfgStr($param['qcloud_secretKey'] ?? ($old['qcloud_secretKey'] ?? '')),
                'qcloud_bucket' => $this->cfgStr($param['qcloud_bucket'] ?? ($old['qcloud_bucket'] ?? '')),
                'qcloud_region' => $this->cfgStr($param['qcloud_region'] ?? ($old['qcloud_region'] ?? '')),
                'qcloud_cosUrl' => $this->cfgStr($param['qcloud_cosUrl'] ?? ($old['qcloud_cosUrl'] ?? '')),
                'ali_accessKeyId' => $this->cfgStr($param['ali_accessKeyId'] ?? ($old['ali_accessKeyId'] ?? '')),
                'ali_accessKeySecret' => $this->cfgStr($param['ali_accessKeySecret'] ?? ($old['ali_accessKeySecret'] ?? '')),
                'ali_endpoint' => $this->cfgStr($param['ali_endpoint'] ?? ($old['ali_endpoint'] ?? '')),
                'ali_bucket' => $this->cfgStr($param['ali_bucket'] ?? ($old['ali_bucket'] ?? '')),
                'ali_url' => $this->cfgStr($param['ali_url'] ?? ($old['ali_url'] ?? '')),
            ];
            $this->writeConfigFile('upload', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存商城设置
     * @param $param
     * @return array
     */
    public function saveShop($param) : array
    {
        try {
            $old = (array)config('shop');
            $data = [
                'default_stock' => $this->cfgNum($param['default_stock'] ?? ($old['default_stock'] ?? '99'), '99'),
                'warning_stock' => $this->cfgNum($param['warning_stock'] ?? ($old['warning_stock'] ?? '5'), '5'),
                'is_exchange' => (string)$this->cfgInt($param['is_exchange'] ?? ($old['is_exchange'] ?? 0), 0, 0, 1),
                'exchange_ratio' => $this->cfgNum($param['exchange_ratio'] ?? ($old['exchange_ratio'] ?? '100'), '100'),
                'mini_integral' => $this->cfgNum($param['mini_integral'] ?? ($old['mini_integral'] ?? '0'), '0'),
                'use_ratio' => $this->cfgNum($param['use_ratio'] ?? ($old['use_ratio'] ?? '0'), '0'),
                'close_time' => $this->cfgNum($param['close_time'] ?? ($old['close_time'] ?? '0'), '0'),
                'send_time' => $this->cfgNum($param['send_time'] ?? ($old['send_time'] ?? '0'), '0'),
                'finish_time' => $this->cfgNum($param['finish_time'] ?? ($old['finish_time'] ?? '0'), '0'),
                'is_free_shipping' => (string)$this->cfgInt($param['is_free_shipping'] ?? ($old['is_free_shipping'] ?? 0), 0, 0, 1),
                'free_price' => $this->cfgNum($param['free_price'] ?? ($old['free_price'] ?? '0'), '0'),
                'is_refund' => (string)$this->cfgInt($param['is_refund'] ?? ($old['is_refund'] ?? 0), 0, 0, 1),
                'refund_time' => $this->cfgNum($param['refund_time'] ?? ($old['refund_time'] ?? '0'), '0'),
                'refund_name' => $this->cfgStr($param['refund_name'] ?? ($old['refund_name'] ?? '')),
                'refund_tel' => $this->cfgStr($param['refund_tel'] ?? ($old['refund_tel'] ?? '')),
                'refund_address' => $this->cfgStr($param['refund_address'] ?? ($old['refund_address'] ?? '')),
                'refund_reason1' => $this->cfgStr($param['refund_reason1'] ?? ($old['refund_reason1'] ?? '')),
                'refund_reason2' => $this->cfgStr($param['refund_reason2'] ?? ($old['refund_reason2'] ?? '')),
                'is_bill' => (string)$this->cfgInt($param['is_bill'] ?? ($old['is_bill'] ?? 0), 0, 0, 1),
                'bill_time' => $this->cfgNum($param['bill_time'] ?? ($old['bill_time'] ?? '0'), '0'),
            ];
            $this->writeConfigFile('shop', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存快递设置
     * @param $param
     * @return array
     */
    public function saveExpress($param) : array
    {
        try {
            $old = (array)config('express');
            $data = [
                'type' => (string)$this->cfgInt($param['m_type'] ?? ($old['type'] ?? 0), 0, 0, 2),
                'appCode' => $this->cfgStr($param['m_app_code'] ?? ($old['appCode'] ?? '')),
                'appSecret' => $this->cfgStr($param['m_app_secret'] ?? ($old['appSecret'] ?? '')),
            ];
            if (array_key_exists('m_express', $param)) {
                $list = [];
                foreach (explode(',', $this->cfgStr($param['m_express'])) as $row) {
                    $cell = explode('|', $row);
                    if (count($cell) < 2) {
                        continue;
                    }
                    $name = $this->cfgStr($cell[0]);
                    $code = preg_replace('/[^A-Za-z0-9_\-]/', '', $this->cfgStr($cell[1]));
                    if ($name !== '' && $code !== '') {
                        $list[] = ['name' => $name, 'code' => $code];
                    }
                }
                $data['list'] = $list;
            } else {
                $data['list'] = $old['list'] ?? [];
            }
            $this->writeConfigFile('express', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存支付设置
     * @param $param
     * @return array
     */
    public function savePay($param) : array
    {
        try {
            $old = (array)config('pay');
            $oldWechat = (array)($old['wechat_pay'] ?? []);
            $oldAli = (array)($old['ali_pay'] ?? []);
            $data = [
                'wechat_pay' => [
                    'open' => $this->cfgInt($param['m_wechat_pay'] ?? ($oldWechat['open'] ?? 0), 0, 0, 1),
                    'mchid' => $this->cfgStr($param['m_wechat_mchid'] ?? ($oldWechat['mchid'] ?? '')),
                    'key' => $this->cfgStr($param['m_wechat_key'] ?? ($oldWechat['key'] ?? '')),
                    'apiclient_cert' => $this->cfgStr($param['m_wechat_apiclient_cert'] ?? ($oldWechat['apiclient_cert'] ?? '')),
                    'apiclient_key' => $this->cfgStr($param['m_wechat_apiclient_key'] ?? ($oldWechat['apiclient_key'] ?? '')),
                    'notify_url' => $this->cfgStr($param['m_wechat_notify_url'] ?? ($oldWechat['notify_url'] ?? '')),
                ],
                'ali_pay' => [
                    'open' => $this->cfgInt($param['m_ali_pay'] ?? ($oldAli['open'] ?? 0), 0, 0, 1),
                    'app_id' => $this->cfgStr($param['m_ali_app_id'] ?? ($oldAli['app_id'] ?? '')),
                    'public_key' => $this->cfgText($param['m_ali_public_key'] ?? ($oldAli['public_key'] ?? '')),
                    'private_key' => $this->cfgText($param['m_ali_private_key'] ?? ($oldAli['private_key'] ?? '')),
                    'notify_url' => $this->cfgStr($param['m_ali_notify_url'] ?? ($oldAli['notify_url'] ?? '')),
                    'return_url' => $this->cfgStr($param['m_ali_return_url'] ?? ($oldAli['return_url'] ?? '')),
                ],
                'balance_pay' => $this->cfgInt($param['m_balance_pay'] ?? ($old['balance_pay'] ?? 0), 0, 0, 1),
                'cod_pay' => $this->cfgInt($param['m_cod_pay'] ?? ($old['cod_pay'] ?? 0), 0, 0, 1),
            ];
            $this->writeConfigFile('pay', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存短信设置
     * @param $param
     * @return array
     */
    public function saveSms($param) : array
    {
        try {
            $old = (array)config('sms');
            $data = [
                'type' => $this->cfgInt($param['m_type'] ?? ($old['type'] ?? 0), 0, 0, 9),
                'appCode' => $this->cfgStr($param['m_app_code'] ?? ($old['appCode'] ?? '')),
                'appSecret' => $this->cfgStr($param['m_app_secret'] ?? ($old['appSecret'] ?? '')),
                'signId' => $this->cfgStr($param['m_sign_id'] ?? ($old['signId'] ?? '')),
                'codeTemplateId' => $this->cfgStr($param['m_code_template_id'] ?? ($old['codeTemplateId'] ?? '')),
            ];
            $this->writeConfigFile('sms', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存微信设置
     * @param $param
     * @return array
     */
    public function saveWechat($param) : array
    {
        try {
            $old = (array)config('wechat');
            $oldMp = (array)($old['mp'] ?? []);
            $oldMini = (array)($old['miniapp'] ?? []);
            $oldOpen = (array)($old['open'] ?? []);
            $data = [
                'mp' => [
                    'title' => $this->cfgStr($param['m_title'] ?? ($oldMp['title'] ?? '')),
                    'appid' => $this->cfgStr($param['m_appid'] ?? ($oldMp['appid'] ?? '')),
                    'appsecret' => $this->cfgStr($param['m_appsecret'] ?? ($oldMp['appsecret'] ?? '')),
                ],
                'miniapp' => [
                    'title' => $this->cfgStr($param['m_miniapp_title'] ?? ($oldMini['title'] ?? '')),
                    'appid' => $this->cfgStr($param['m_miniapp_appid'] ?? ($oldMini['appid'] ?? '')),
                    'appsecret' => $this->cfgStr($param['m_miniapp_appsecret'] ?? ($oldMini['appsecret'] ?? '')),
                    'auto_send' => $this->cfgStr($param['m_auto_send'] ?? ($oldMini['auto_send'] ?? '0')),
                ],
                'open' => [
                    'appid' => $this->cfgStr($param['m_open_appid'] ?? ($oldOpen['appid'] ?? '')),
                    'appsecret' => $this->cfgStr($param['m_open_appsecret'] ?? ($oldOpen['appsecret'] ?? '')),
                ],
            ];
            $this->writeConfigFile('wechat', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存协议设置
     * @param $param
     * @return array
     */
    public function saveAgreement($param) : array
    {
        try {
            $old = (array)config('agreement');
            $data = [
                'user' => $this->cfgText($param['m_user_info'] ?? ($old['user'] ?? '')),
                'privacy' => $this->cfgText($param['m_privacy_info'] ?? ($old['privacy'] ?? '')),
            ];
            $this->writeConfigFile('agreement', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存消息设置
     * @param $param
     * @return array
     */
    public function saveMessage($param) : array
    {
        try {
            $old = (array)config('message');
            $fields = [
                'sms_user_pay', 'sms_user_send', 'sms_user_refund',
                'sms_user_pay_id', 'sms_user_send_id', 'sms_user_refund_id',
                'sms_store_pay', 'sms_store_refund',
                'sms_store_pay_id', 'sms_store_refund_id',
                'gzh_user_pay', 'gzh_user_send', 'gzh_user_refund',
                'gzh_user_pay_id', 'gzh_user_send_id', 'gzh_user_refund_id',
                'gzh_store_pay', 'gzh_store_refund',
                'gzh_store_pay_id', 'gzh_store_refund_id',
                'miniapp_user_pay', 'miniapp_user_send', 'miniapp_user_refund',
                'miniapp_user_pay_id', 'miniapp_user_send_id', 'miniapp_user_refund_id'
            ];
            $data = [];
            foreach ($fields as $field) {
                $data[$field] = $this->cfgStr($param[$field] ?? ($old[$field] ?? ''));
            }
            $this->writeConfigFile('message', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

}
