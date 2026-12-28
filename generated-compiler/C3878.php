<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3878 {
public static function f3878($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = ord($__astroCompiler_M[$t3]);
$t4 = ($l1 + 4294967230) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 7; } else { break 1; }
} while (false);
do {
$t5 = ($l1 + 4294967198) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 7; } else { break 1; }
} while (false);
do {
$t6 = ($l1 + 4294967186) & 0xFFFFFFFF;
if ($t6 === 0) { break 9; } elseif ($t6 === 1) { break 5; } else { break 1; }
} while (false);
$t7 = ($l1 === 46);
if ($t7) { break 7; }
$t8 = ($l1 === 79);
if ($t8) { break 4; }
$t9 = ($l1 === 88);
if ($t9) { break 5; }
$t10 = ($l1 === 120);
if ($t10) { break 5; }
} while (false);
$t11 = (((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t11) { break 8; }
} while (false);
$t12 = C4500::f4500($l0, 149);
$s0 = $t12;
return $s0;
} while (false);
$t13 = C4499::f4499($l0, 151);
$s0 = $t13;
return $s0;
} while (false);
$t14 = C4499::f4499($l0, 152);
$s0 = $t14;
return $s0;
} while (false);
$t15 = C4499::f4499($l0, 153);
$s0 = $t15;
return $s0;
} while (false);
$t16 = C3776::f3776($l0);
$t17 = C4502::f4502($l0);
$s0 = $t17;
return $s0;
} while (false);
$t18 = C3776::f3776($l0);
$t19 = C4504::f4504($l0);
$s0 = $t19;
return $s0;
} while (false);
$t20 = C3776::f3776($l0);
$t21 = C4500::f4500($l0, 156);
$s0 = $t21;
return $s0;
} while (false);
$t22 = C4503::f4503($l0);
return $t22;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
