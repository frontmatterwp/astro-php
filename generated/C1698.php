<?php
namespace AstroPHP\Internal\Generated;
final class C1698 {
public static function f1698($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
$t2 = $l0 & 255;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
do {
$t3 = $l2;
if ($t3) { break 1; }
$l2 = 0;
break 4;
} while (false);
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
do {
do {
do {
do {
$l1 = $l1;
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) + 4294967294) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 5; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 3; } else { break 5; }
} while (false);
$t6 = (($l1 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 25) & 0xFFFFFFFF;
break 3;
} while (false);
$t7 = (($l1 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = ((unpack('V', $__astroPHP_M, $t7)[1]) + 25) & 0xFFFFFFFF;
break 2;
} while (false);
$t8 = (($l1 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 24) & 0xFFFFFFFF;
} while (false);
$t9 = $l0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 0);
if ($t10) { break 1; }
$l2 = 1;
break 5;
} while (false);
$l0 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l0;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t11 = $l0;
if ($t11) { continue 1; }
break;
}
$l2 = 0;
break 3;
} while (false);
do {
$t12 = $l2;
if ($t12) { break 1; }
$l2 = 1;
break 3;
} while (false);
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l2 = 0;
do {
do {
do {
do {
$l1 = $l1;
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) + 4294967294) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 7; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 3; } else { break 7; }
} while (false);
$t15 = (($l1 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = ((unpack('V', $__astroPHP_M, $t15)[1]) + 25) & 0xFFFFFFFF;
break 3;
} while (false);
$t16 = (($l1 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = ((unpack('V', $__astroPHP_M, $t16)[1]) + 25) & 0xFFFFFFFF;
break 2;
} while (false);
$t17 = (($l1 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = ((unpack('V', $__astroPHP_M, $t17)[1]) + 24) & 0xFFFFFFFF;
} while (false);
$l2 = 0;
$t18 = $l0; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 0);
if ($t19) { break 3; }
$l0 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l2 = $l0;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t20 = $l0;
if ($t20) { continue 1; }
break;
}
$l2 = 1;
break 2;
} while (false);
do {
$t21 = $l2;
if ($t21) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
do {
do {
do {
$t22 = $l1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) + 4294967294) & 0xFFFFFFFF;
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 4; } elseif ($t23 === 2) { break 2; } elseif ($t23 === 3) { break 3; } else { break 4; }
} while (false);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 25; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l2 = ord($__astroPHP_M[$t25]);
break 3;
} while (false);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (unpack('V', $__astroPHP_M, $t26)[1]) + 25; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l2 = ord($__astroPHP_M[$t27]);
break 2;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = (unpack('V', $__astroPHP_M, $t28)[1]) + 24; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l2 = ord($__astroPHP_M[$t29]);
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
