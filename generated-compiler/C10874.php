<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10874 {
public static function f10874($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 44);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l0 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l1 === $l0);
if ($t2) { break 1; }
$l4 = ($l2 + $l0) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((((__s32($l5) > __s32(5))) ? (($l5 + 4294967290) & 0xFFFFFFFF) : 5) + 4294967295) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 8; } elseif ($t4 === 3) { break 4; } elseif ($t4 === 4) { break 5; } elseif ($t4 === 5) { break 6; } else { break 8; }
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$t5 = C10803::f10803(($l4 + 4) & 0xFFFFFFFF);
$l3 = $t5 | $l3;
break 6;
} while (false);
$t6 = (($l4 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 2);
if ($t7) { break 4; }
$l3 = $l3 | 32768;
break 5;
} while (false);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967295);
if ($t9) { break 4; }
$t10 = C10874::f10874($l4);
$l3 = $t10 | $l3;
break 4;
} while (false);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 4294967295);
if ($t12) { break 3; }
$t13 = C10874::f10874($l4);
$l3 = $t13 | $l3;
break 3;
} while (false);
$t14 = C10874::f10874(($l4 + 4) & 0xFFFFFFFF);
$l3 = $t14 | $l3;
break 2;
} while (false);
$t15 = C10874::f10874(($l4 + 8) & 0xFFFFFFFF);
$t16 = C10874::f10874(($l4 + 20) & 0xFFFFFFFF);
$l3 = (($t15 | $t16) | $l3) | 1081344;
} while (false);
$l0 = ($l0 + 44) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
