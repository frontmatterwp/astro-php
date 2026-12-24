<?php
namespace AstroPHP\Internal\Generated;
final class C355 {
public static function f355($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 !== 3);
if ($t2) { break 1; }
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l3 = ($l0 + 2) & 0xFFFFFFFF;
$t4 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) ^ 26984) | ((ord($__astroPHP_M[$t4])) ^ 115)) & 65535;
if ($t5) { break 1; }
$l3 = 31;
break 3;
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((((ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8))) ^ 30066) | ((ord($__astroPHP_M[$t7])) ^ 101)) & 65535;
if ($t8) { break 1; }
$l3 = 89;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t9 = ($l2 + 4294967294) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 4; } elseif ($t9 === 2) { break 1; } elseif ($t9 === 3) { break 3; } else { break 4; }
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t10)[1]) === 2003792488));
$l4 = ($l3) ? 32 : 4;
$t11 = ($l3 === 0);
if ($t11) { break 4; }
$l3 = $l4;
break 6;
} while (false);
do {
$t12 = C1937::f1937($l0, 1079456, $l2);
$t13 = $t12;
if ($t13) { break 1; }
$l3 = 33;
break 6;
} while (false);
$t14 = ($l2 !== 5);
if ($t14) { break 2; }
} while (false);
do {
$t15 = C1937::f1937($l0, 1079458, $l2);
$t16 = $t15;
if ($t16) { break 1; }
$l3 = 34;
break 5;
} while (false);
$t17 = C1937::f1937($l0, 1079463, $l2);
$l4 = $t17;
$l3 = ($l4) ? 4 : 45;
do {
$t18 = ($l2 === 3);
if ($t18) { break 1; }
$l3 = $l3;
break 5;
} while (false);
$l3 = $l3;
$t19 = $l4;
if ($t19) { break 3; }
break 4;
} while (false);
$t20 = ($l2 === 3);
if ($t20) { break 2; }
$l3 = 4;
break 3;
} while (false);
$l3 = $l4;
$t21 = ($l2 !== 3);
if ($t21) { break 2; }
} while (false);
$t22 = C1937::f1937($l0, 1079468, $l2);
$l3 = ($t22) ? 4 : 72;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
