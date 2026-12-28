<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11635 {
public static function f11635($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11789::f11789(($l2 + 24) & 0xFFFFFFFF, $l1, 1238461, 5);
$t0 = C11781::f11781(($l2 + 24) & 0xFFFFFFFF, 1238484, 4, $l0, 1238468);
$l1 = $t0;
C11632::f11632(($l2 + 16) & 0xFFFFFFFF, $l0);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 32; $t3 = unpack('P', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = C11781::f11781($l1, 1238504, 4, ($l2 + 32) & 0xFFFFFFFF, 1238488);
$l1 = $t4;
C11633::f11633(($l2 + 8) & 0xFFFFFFFF, $l0);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 40; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = C11781::f11781($l1, 1238508, 7, ($l2 + 40) & 0xFFFFFFFF, 1238488);
$t9 = C11782::f11782($t8);
$l0 = $t9;
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
