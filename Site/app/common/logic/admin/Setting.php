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

class Setting extends Base
{
    /**
     * 保存主题设置
     * @param $param
     * @return array
     */
    public function saveTheme($param) : array
    {
        try {
            $old = (array)config('setting');
            $data = [
                'theme' => $this->cfgKey($param['theme'] ?? ($old['theme'] ?? '')),
                'open_card' => $this->cfgStr($old['open_card'] ?? ''),
                'card_pic' => $this->cfgStr($old['card_pic'] ?? ''),
                'card_url1' => $this->cfgStr($old['card_url1'] ?? ''),
                'card_url2' => $this->cfgStr($old['card_url2'] ?? ''),
                'category_type' => $this->cfgStr($old['category_type'] ?? ''),
            ];
            $this->writeConfigFile('setting', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

    /**
     * 保存手机端设置
     * @param $param
     * @return array
     */
    public function saveMobile($param) : array
    {
        try {
            $old = (array)config('setting');
            $data = [
                'theme' => $this->cfgKey($old['theme'] ?? ''),
                'open_card' => $this->cfgStr($param['open_card'] ?? ($old['open_card'] ?? '')),
                'card_pic' => $this->cfgStr($param['card_pic'] ?? ($old['card_pic'] ?? '')),
                'card_url1' => $this->cfgStr($param['card_url1'] ?? ($old['card_url1'] ?? '')),
                'card_url2' => $this->cfgStr($param['card_url2'] ?? ($old['card_url2'] ?? '')),
                'category_type' => $this->cfgStr($param['category_type'] ?? ($old['category_type'] ?? '')),
            ];
            $this->writeConfigFile('setting', $data);
            return success();
        } catch (\Throwable $e) {
            return fail($e->getMessage());
        }
    }

}
