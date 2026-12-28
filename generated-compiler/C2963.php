<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2963 {
public static function f2963($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C2561::f2561(($l1 + 8) & 0xFFFFFFFF);
$l4 = $t0;
C5705::f5705(($l3 + 20) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, $l4);
do {
$t1 = C2470::f2470(($l3 + 20) & 0xFFFFFFFF);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t3)[1]), 28);
$l5 = 2;
$l6 = 0;
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l5;
do {
do {
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$l8 = 2;
do {
do {
do {
do {
do {
do {
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l5 = ord($__astroCompiler_M[$t6]);
$t7 = ($l5 + 4294967294) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 7; } elseif ($t7 === 2) { break 7; } elseif ($t7 === 3) { break 6; } elseif ($t7 === 4) { break 3; } else { break 1; }
} while (false);
$t8 = ($l5 === 28);
if ($t8) { break 3; }
$t9 = ($l5 !== 255);
if ($t9) { break 6; }
$l7 = 1;
$t10 = (($l6 & 1) === 0);
if ($t10) { break 4; }
break 6;
} while (false);
$l7 = 1;
$t11 = (($l6 & 1) === 0);
if ($t11) { break 3; }
break 5;
} while (false);
$l6 = 1;
$l9 = $l7 & 1;
$l7 = 0;
$l5 = 0;
$t12 = ($l9 === 0);
if ($t12) { break 5; }
break 4;
} while (false);
$l7 = 1;
$t13 = $l6 & 1;
if ($t13) { break 3; }
} while (false);
$l6 = 0;
$l5 = 1;
break 3;
} while (false);
$l6 = 1;
$l9 = $l7 & 1;
$l7 = 0;
$l5 = 0;
$t14 = ($l9 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = C2964::f2964(($l0 + 48) & 0xFFFFFFFF, $l4, $l8);
break 3;
} while (false);
$l2 = ($l2 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
