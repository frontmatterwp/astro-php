<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1149 {
public static function f1149($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$l5 = 4;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = (($l2 + $l5) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
$t1 = ($l4 < $l6);
if ($t1) { break 2; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t2 = ($l5 !== 28);
if ($t2) { continue 1; }
break;
}
$t3 = (__s32($l4) <= __s32(4294967295));
if ($t3) { break 2; }
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 24; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 16; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 8; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
C3392::f3392($l3, $l1, ($l3 + 8) & 0xFFFFFFFF, $l4);
$t13 = $l3; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1096144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1094436, 119, 1094496);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
