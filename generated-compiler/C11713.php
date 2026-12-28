<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11713 {
public static function f11713($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 4294967268;
do {
$t0 = ($l4 & 4294967293) | ($l0 & 3);
if ($t0) { break 1; }
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === $l1);
if ($t2) { break 1; }
$l6 = 4294967290;
break 2;
} while (false);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) > 999999999);
if ($t5) { break 2; }
do {
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = C11642::f11642($l2, $l5);
$t8 = $t7;
if ($t8) { break 3; }
$t9 = $l3; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l5; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l5 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((__sub64((__sub64((unpack('P', $__astroCompiler_M, $t9)[1]), (unpack('P', $__astroCompiler_M, $t10)[1]))), (((int)((__s32((unpack('V', $__astroCompiler_M, $t11)[1])) < __s32((unpack('V', $__astroCompiler_M, $t12)[1])))))))) > -1);
if ($t13) { break 2; }
$l6 = 4294967223;
break 3;
} while (false);
$t14 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('P', $__astroCompiler_M, $t14)[1]) < 0);
if ($t15) { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
