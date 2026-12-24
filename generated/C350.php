<?php
namespace AstroPHP\Internal\Generated;
final class C350 {
public static function f350($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = 4;
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 4; } else { break 6; }
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = (($l2 + 2) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l0 = (((((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) ^ 27765) | ((ord($__astroPHP_M[$t4])) ^ 108)) & 65535) ? 4 : 91;
break 5;
} while (false);
do {
$t5 = C1937::f1937($l2, 1079393, $l3);
$t6 = $t5;
if ($t6) { break 1; }
$l0 = 27;
break 5;
} while (false);
$l0 = 4;
$t7 = ($l3 + 4294967292) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 4; } elseif ($t7 === 3) { break 4; } elseif ($t7 === 4) { break 2; } else { break 4; }
} while (false);
do {
$t8 = C1937::f1937($l2, 1079395, $l3);
$t9 = $t8;
if ($t9) { break 1; }
$l0 = 67;
break 4;
} while (false);
$l0 = 4;
$t10 = ($l3 + 4294967292) & 0xFFFFFFFF;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 3; } elseif ($t10 === 3) { break 3; } elseif ($t10 === 4) { break 1; } else { break 3; }
} while (false);
do {
$t11 = C1937::f1937($l2, 1079400, $l3);
$t12 = $t11;
if ($t12) { break 1; }
$l0 = 62;
break 3;
} while (false);
$l0 = 4;
$t13 = ($l3 !== 4);
if ($t13) { break 2; }
} while (false);
$t14 = C1937::f1937($l2, 1079408, $l3);
$l0 = ($t14) ? 4 : 63;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
